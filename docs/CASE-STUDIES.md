# Debugging case studies

Each case is intentionally constructed and uses fictional input. The complete executable versions live in [Cases.php](../src/Cases.php), with automated assertions in [run.php](../tests/run.php). Snippets below illustrate the relevant changes, not standalone applications.

## 01 — Zero quantity is overwritten

**Symptom:** A quantity of `0` becomes `1`.

**Root cause:** PHP's `empty()` treats zero and the string `"0"` as empty, conflating valid values with missing fields.

**Before**

```php
return empty($input['quantity']) ? 1 : (int) $input['quantity'];
```

**After**

```php
if (!array_key_exists('quantity', $input)) {
    return 1;
}
$value = $input['quantity'];
if (!is_int($value) && !is_string($value)) {
    throw new InvalidArgumentException('Quantity must be an integer.');
}
$quantity = filter_var($value, FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 0, 'max_range' => 1000],
]);
if ($quantity === false) {
    throw new InvalidArgumentException('Invalid quantity.');
}
return $quantity;
```

**Regression coverage:** zero, missing input, malformed strings, null, booleans and allowed bounds. The example's business contract permits zero; real checkout rules may differ.

## 02 — Incorrect monetary total

**Symptom:** Converting `0.29` to cents via a float and truncating produces 28 instead of 29 in the tested runtime.

**Root cause:** Binary floating-point representation is approximate; casting to an integer truncates the fractional part.

**Before**

```php
return (int) (array_sum($prices) * 100);
```

**After (core conversion)**

```php
// After validating a non-negative decimal string with 0–2 decimal places:
$cents = (int) $matches[1] * 100
       + (int) str_pad($matches[2] ?? '', 2, '0');
```

The complete method validates decimal strings, accumulates integer cents and checks overflow. This deliberately supports two-decimal currencies and non-negative prices only; taxes, discounts and other currency precisions require separate rules.

**Regression coverage:** 29 cents, mixed decimal precision, sub-cent values, negative prices and empty baskets.

## 03 — Missing ownership authorization

**Symptom:** A signed-in user can pass an access check for another user's record.

**Root cause:** Authentication is mistaken for authorization.

**Before**

```php
return isset($session['user_id']);
```

**After**

```php
return $ownerId > 0
    && isset($session['user_id'])
    && is_int($session['user_id'])
    && $session['user_id'] === $ownerId;
```

The session identity must originate from a trusted server-side login flow, and the owner ID must be read from the protected record. This is an ownership example, not a complete authentication or session management system.

**Regression coverage:** owner, non-owner, unauthenticated user and invalid identity.

## 04 — Invalid JSON is silently accepted

**Symptom:** Malformed JSON is treated like an empty request object.

**Root cause:** `json_decode()` returns null on errors by default; casting to an array obscures that failure.

**Before**

```php
return (array) json_decode($body, true);
```

**After**

```php
$decoded = json_decode($body, false, 512, JSON_THROW_ON_ERROR);
if (!$decoded instanceof stdClass) {
    throw new InvalidArgumentException('Expected a JSON object.');
}
return get_object_vars($decoded);
```

The caller should map malformed JSON to an appropriate client error and then validate the fields separately. Nested objects remain objects by design.

**Regression coverage:** invalid JSON, valid and empty objects, arrays, scalars and null.

## 05 — Incorrect page offset

**Symptom:** Page 1 with 20 records per page starts at offset 20, skipping the first 20 records.

**Before**

```php
return $page * $size;
```

**After**

```php
if ($page < 1 || $size < 1 || $size > 100
    || $page - 1 > intdiv(PHP_INT_MAX, $size)) {
    throw new InvalidArgumentException('Invalid pagination parameters.');
}
return ($page - 1) * $size;
```

**Regression coverage:** first and subsequent pages, invalid bounds and overflow. Database pagination also needs a deterministic sort order.

## 06 — Unsafe SQL string interpolation

**Symptom:** An email containing an apostrophe can break a query. SQL interpolation can also introduce injection vulnerabilities.

**Before (do not execute with untrusted input)**

```php
$sql = "SELECT id, email FROM users WHERE email = '$email'";
```

**After**

```php
$sql = 'SELECT id, email FROM users WHERE email = :email';
$stmt = $pdo->prepare($sql);
$stmt->execute(['email' => $email]);
```

The complete implementation checks prepare/execute failures and returns associative results. The SQL text and user data are kept separate. Bound parameters protect values, not dynamic identifiers; those require allowlisting.

**Regression coverage:** apostrophes, stable SQL statement and SQL-like input treated as data. The optional SQLite integration test uses a disposable in-memory database and checks exact matching. It was not run in the recorded environment because `pdo_sqlite` was unavailable.
