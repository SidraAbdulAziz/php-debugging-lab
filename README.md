<h1 align="center">PHP Debugging Lab</h1>

<p align="center">
<strong>Practical Backend Troubleshooting & PHP Solutions</strong>
</p>

<p align="center">
Core PHP · PDO · Debugging · Secure Coding
</p>

<p align="center">
<a href="src/Cases.php">Explore Source Code</a> ·
<a href="docs/CASE-STUDIES.md">View Case Studies</a>
</p>

---

## Project Overview

A collection of practical PHP debugging examples focused on backend reliability, business logic, database operations, and access control.

Each case demonstrates a defective implementation, its root cause, a focused correction, and regression checks using synthetic data.

## Debugging Case Studies

| Case | Root Cause | Implemented Solution |
| :--- | :--- | :--- |
| **01. Input Validation** | Incorrect handling of zero values | Preserve valid values and validate integer input |
| **02. Monetary Calculations** | Floating-point truncation | Calculate monetary values using integer cents |
| **03. Record Authorization** | Missing ownership verification | Validate authenticated identity and record ownership |
| **04. JSON Request Handling** | Silent JSON decoding errors | Exception handling and request object validation |
| **05. Pagination** | Incorrect offset calculation | Correct offsets and validate page boundaries |
| **06. Database Queries** | Direct SQL interpolation | PDO prepared statements and parameter binding |

[Explore complete before-and-after code examples](docs/CASE-STUDIES.md).

## Technical Approach

- Reproduce the issue and identify its conditions.
- Investigate the underlying root cause.
- Implement focused and maintainable corrections.
- Validate expected behavior and edge cases.

## Repository Structure

| Resource | Description |
| :--- | :--- |
| [src/Cases.php](src/Cases.php) | Original and corrected PHP implementations |
| [tests/run.php](tests/run.php) | Executable regression checks |
| [docs/CASE-STUDIES.md](docs/CASE-STUDIES.md) | Detailed technical explanations and code examples |

## Getting Started

**Requirements**

- PHP 8.2 or later (64-bit)
- PDO extension
- PDO SQLite for the optional database check

No Composer dependencies or web server are required.

**Clone the repository**

    git clone https://github.com/sidraabdulaziz/php-debugging-lab.git

**Open the project**

    cd php-debugging-lab

**Run the examples and checks**

    php tests/run.php

The deliberately defective implementations are intended for offline technical demonstrations, not production use.

---

<h2 align="center">Let's Work Together</h2>

<p align="center">
PHP Development · Backend Debugging · Custom Software Solutions
</p>

<p align="center">
<strong>
<a href="https://www.fiverr.com/s/jyo2807">Hire me on Fiverr</a>
&nbsp; · &nbsp;
<a href="https://www.linkedin.com/in/sidra-abdul-aziz/">Connect on LinkedIn</a>
</strong>
</p>

<p align="center">
Developed by <a href="https://github.com/sidraabdulaziz">Sidra Aziz</a>
</p>
