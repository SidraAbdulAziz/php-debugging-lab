<?php
declare(strict_types=1);

require __DIR__ . '/../src/Cases.php';

use DebuggingLab\Broken;
use DebuggingLab\Fixed;

$pass = $fail = $skip = 0;
function check(string $name, callable $test): void
{
    global $pass, $fail;
    try {
        if ($test() !== true) {
            throw new RuntimeException('Assertion did not return true');
        }
        echo "PASS  $name\n";
        $pass++;
    } catch (Throwable $e) {
        echo "FAIL  $name: {$e->getMessage()}\n";
        $fail++;
    }
}
function throws(string $class, callable $fn): bool
{
    try { $fn(); } catch (Throwable $e) { return $e instanceof $class; }
    return false;
}

check('01 reproduce: zero silently becomes one', fn() => Broken::quantity(['quantity' => 0]) === 1);
check('01 fix: preserve zero', fn() => Fixed::quantity(['quantity' => 0]) === 0 && Fixed::quantity(['quantity' => '0']) === 0);
check('01 regression: missing value defaults to one', fn() => Fixed::quantity([]) === 1);
check('01 regression: reject invalid quantity', fn() => throws(InvalidArgumentException::class, fn() => Fixed::quantity(['quantity' => '2abc'])));
check('01 regression: reject null and boolean', fn() => throws(InvalidArgumentException::class, fn() => Fixed::quantity(['quantity' => null])) && throws(InvalidArgumentException::class, fn() => Fixed::quantity(['quantity' => true])));
check('01 regression: bounds', fn() => Fixed::quantity(['quantity' => '1000']) === 1000 && throws(InvalidArgumentException::class, fn() => Fixed::quantity(['quantity' => 1001])));

check('02 reproduce: floating-point truncation', fn() => Broken::totalCents(['0.29']) === 28);
check('02 fix: exact cents', fn() => Fixed::totalCents(['0.29']) === 29);
check('02 regression: mixed decimal lengths', fn() => Fixed::totalCents(['19.99', '0.1', '2']) === 2209);
check('02 regression: reject sub-cent values', fn() => throws(InvalidArgumentException::class, fn() => Fixed::totalCents(['1.001'])));
check('02 regression: empty basket and negative price', fn() => Fixed::totalCents([]) === 0 && throws(InvalidArgumentException::class, fn() => Fixed::totalCents(['-1'])));

check('03 reproduce: authenticated non-owner is allowed', fn() => Broken::canAccess(['user_id' => 2], 1));
check('03 fix: deny non-owner', fn() => !Fixed::canAccess(['user_id' => 2], 1));
check('03 regression: allow owner', fn() => Fixed::canAccess(['user_id' => 1], 1));
check('03 regression: deny unauthenticated and invalid identity', fn() => !Fixed::canAccess([], 1) && !Fixed::canAccess(['user_id' => '1'], 1) && !Fixed::canAccess(['user_id' => 0], 0));

check('04 reproduce: malformed JSON accepted as empty array', fn() => Broken::decodeObject('{invalid') === []);
check('04 fix: reject malformed JSON', fn() => throws(JsonException::class, fn() => Fixed::decodeObject('{invalid')));
check('04 regression: valid object and empty object', fn() => Fixed::decodeObject('{"quantity":0}') === ['quantity' => 0] && Fixed::decodeObject('{}') === []);
check('04 regression: reject array, scalar and null', fn() => throws(InvalidArgumentException::class, fn() => Fixed::decodeObject('[]')) && throws(InvalidArgumentException::class, fn() => Fixed::decodeObject('42')) && throws(InvalidArgumentException::class, fn() => Fixed::decodeObject('null')));

check('05 reproduce: first page skips initial rows', fn() => Broken::pageOffset(1, 20) === 20);
check('05 fix: first page starts at zero', fn() => Fixed::pageOffset(1, 20) === 0);
check('05 regression: subsequent page', fn() => Fixed::pageOffset(3, 20) === 40);
check('05 regression: invalid bounds and overflow', fn() => throws(InvalidArgumentException::class, fn() => Fixed::pageOffset(0, 20)) && throws(InvalidArgumentException::class, fn() => Fixed::pageOffset(1, 101)) && throws(InvalidArgumentException::class, fn() => Fixed::pageOffset(PHP_INT_MAX, 100)));

check('06 reproduce: apostrophe enters SQL text', fn() => str_contains(Broken::searchQuery("o'neil@example.test")[0], "o'neil@example.test"));
check('06 fix: statement stays constant; input becomes a parameter', fn() => Fixed::searchQuery("o'neil@example.test") === ['SELECT id, email FROM users WHERE email = :email', ['email' => "o'neil@example.test"]]);
check('06 regression: SQL-like input remains a value', fn() => Fixed::searchQuery("' OR 1=1 --")[0] === Fixed::searchQuery('normal@example.test')[0]);

if (in_array('sqlite', PDO::getAvailableDrivers(), true)) {
    check('06 integration: SQLite bound query matches only exact email', function (): bool {
        $db = new PDO('sqlite::memory:', null, null, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
        $db->exec('CREATE TABLE users (id INTEGER PRIMARY KEY, email TEXT UNIQUE NOT NULL)');
        $insert = $db->prepare('INSERT INTO users (email) VALUES (?)');
        $insert->execute(["o'neil@example.test"]);
        $insert->execute(['normal@example.test']);
        return count(Fixed::findByEmail($db, "o'neil@example.test")) === 1
            && Fixed::findByEmail($db, "' OR 1=1 --") === [];
    });
} else {
    echo "SKIP  06 SQLite integration: pdo_sqlite unavailable\n";
    $skip++;
}
echo "\n$pass passed | $fail failed | $skip skipped\n";
exit($fail === 0 ? 0 : 1);
