<h1 align="center">PHP Debugging Lab</h1>
<p align="center"><strong>Reproduce the bug. Find the cause. Verify the fix.</strong></p>
<p align="center">PHP 8.2+ · Backend troubleshooting · Regression testing</p>

## Overview

A collection of reproducible PHP backend defects, corrected implementations and automated checks. Each case demonstrates a specific failure, its root cause and a focused fix. All examples use synthetic data; no client projects or production incidents are represented.

## Debugging cases

| Case | Defect | Resolution |
| :--- | :--- | :--- |
| 01 · Input validation | A valid zero quantity becomes one | Explicit missing-value check and integer validation |
| 02 · Monetary calculations | Floating-point conversion loses a cent | Exact integer-cent arithmetic |
| 03 · Authorization | A signed-in non-owner can access a record | Explicit ownership check |
| 04 · JSON handling | Invalid JSON is treated as empty input | Exceptions and object validation |
| 05 · Pagination | Page one skips the first set of records | Correct zero-based offset and range checks |
| 06 · Database queries | Input is interpolated into SQL | PDO prepared statement and bound parameter |

[Read the before-and-after case studies](docs/CASE-STUDIES.md) · [Browse PHP implementations](src/Cases.php) · [View test runner](tests/run.php)

## Reproduce and verify

Requirements: 64-bit PHP 8.2 or newer with PDO enabled. No Composer packages or web server are required. Enable `pdo_sqlite` to run the optional in-memory database integration check.

```bash
php tests/run.php
```

The runner confirms the original defect, the corrected behavior and edge cases. It returns a nonzero exit code if any assertion fails. Deliberately defective code is for offline demonstration only; do not expose it through public routes or reuse it in production.

### Recorded verification

| Environment | Passed | Failed | Skipped |
| :--- | ---: | ---: | ---: |
| PHP 8.4.24 CLI | 26 | 0 | 1 |

The SQLite integration test was skipped because the PDO SQLite driver was unavailable in the verification environment. SQL statement construction and parameter separation were checked without a database. This is not a complete security audit or MySQL integration test.

[View recorded test output](docs/TEST-RESULTS.txt)

## Repository structure

```text
php-debugging-lab/
├── src/Cases.php           Broken and fixed implementations
├── tests/run.php           Reproduction and regression checks
├── docs/CASE-STUDIES.md    Diagnosis and before/after examples
├── docs/TEST-RESULTS.txt   Recorded CLI output
├── .gitignore
└── README.md
```

## Developer portfolio

Prepared as a learning and portfolio demonstration for **Sidra DevLab**. Review the examples, reproduce the tests and be ready to explain the fixes when presenting the work.

<p align="center"><a href="https://github.com/SidraDevLab">GitHub</a> &nbsp; · &nbsp; <a href="https://www.fiverr.com/s/jyo2807">Fiverr</a> &nbsp; · &nbsp; <a href="https://www.linkedin.com/in/sidra-abdul-aziz/">LinkedIn</a></p>
