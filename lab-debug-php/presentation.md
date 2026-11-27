---
marp: true
theme: default
paginate: true
size: 16:9
style: |
  @import url('https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&family=Space+Grotesk:wght@500;600;700&display=swap');
  :root { --ink: #10243e; --blue: #0866c6; --aqua: #00a9b7; --lime: #c8e93a; --paper: #f6f9fc; --muted: #64748b; }
  section { font-family: 'DM Sans', Arial, sans-serif; color: var(--ink); background: var(--paper); padding: 54px 70px 50px; font-size: 24px; line-height: 1.35; }
  h1, h2, h3 { font-family: 'Space Grotesk', Arial, sans-serif; color: var(--ink); }
  h1 { font-size: 54px; letter-spacing: -1.8px; margin: 0 0 12px; }
  h2 { font-size: 36px; letter-spacing: -1px; margin: 0 0 25px; }
  h3 { font-size: 23px; margin: 0 0 9px; color: var(--blue); }
  h2::after { content: ''; display: block; width: 56px; height: 5px; margin-top: 11px; background: var(--lime); border-radius: 4px; }
  p, li { font-size: 23px; }
  ul { padding-left: 1.15em; }
  li { margin: 9px 0; }
  strong { color: var(--blue); }
  table { width: 100%; border-collapse: separate; border-spacing: 0; overflow: hidden; border-radius: 12px; font-size: 20px; }
  th { background: var(--blue); color: white; padding: 12px 16px; text-align: left; }
  td { padding: 13px 16px; background: white; border-bottom: 2px solid var(--paper); }
  tr:last-child td { border-bottom: 0; }
  code { font-size: 17px; }
  a { color: var(--blue); }
  section::after { color: var(--blue); font-weight: 700; }
  section.title { color: white; background: linear-gradient(125deg, #06264a 0%, #0866c6 62%, #00a9b7 100%); }
  section.title h1, section.title h2, section.title strong { color: white; }
  section.title h2::after { background: var(--lime); }
  section.title::before { content: ''; position: absolute; width: 520px; height: 520px; border: 70px solid rgba(200,233,58,.22); border-radius: 50%; right: -210px; top: -260px; }
  section.dark { color: #eef7ff; background: #10243e; }
  section.dark h1, section.dark h2, section.dark h3, section.dark strong { color: white; }
  section.dark h2::after { background: var(--lime); }
  section.dark td { color: var(--ink); }
  .logos { position: absolute; top: 44px; right: 65px; display: flex; gap: 18px; align-items: center; }
  .logos img { height: 46px; max-width: 130px; object-fit: contain; }
---

<!-- _class: title -->

<div class="logos"><img src="../lab-product-backlog/images/ofppt-logo.png" alt="OFPPT Logo"><img src="../lab-product-backlog/images/solicode-logo.png" alt="Solicode Logo"></div>

# lab-debug-php
## Finding a Problem in PHP Code

**Student:** Badreddine Hammam  
**Instructor:** ES-SARRAJ Fouad

---

## Plan

1. Introduction and Technical Stack
2. Definitions
3. Problem
4. Solution and Demonstration

---

## Introduction and Technical Stack

This lab shows how to search for a problem in PHP code.

- PHP CLI runs the program in the terminal.
- `php -l` checks the syntax.
- `var_dump` displays values.
- Xdebug can help with breakpoints.

**Verified version:** PHP 8.4.25  
**Requirements:** PHP 8.0 or higher

---

## Quick Start

From the `lab-debug-php` folder:

```bash
php -v
php -r "echo 'Hello, PHP!', PHP_EOL;"
```

The result of the second test is `Hello, PHP!`.

---

## Definitions

- **Debugging:** Finding the cause of a problem in the code.
- **Syntax error:** PHP cannot read the code.
- **Runtime error:** A problem occurs while the code is running.
- **Value:** The content of a variable.
- **Trace:** The list of calls leading to an exception.
- **Breakpoint:** A pause in the code controlled by a debugger.

---

<!-- _class: dark -->

## Problem

**Need:** Find exactly where a problem occurs in PHP code.

The error message or the program's exact behavior was not provided.
The following example is a simple demonstration. It is not the student's actual code.

---

## Step 1: Check the Syntax

In the terminal, run:

```bash
php -l examples/calcul-total/example.php
```

PHP indicates whether the file contains a syntax error.
If there is an error, read the file name and line number.

---

## Step 2: Check the Values

`var_dump` displays a variable's type and value:

```php
var_dump($prix);
var_dump($quantite);
```

Add these lines before the calculation.
They help reveal the values received by the code.

---

## Demonstration: Finding the Error

The price is `25`. The quantity is `3`.
The expected result is `75`.

```php
function calculerTotal(float $prix, int $quantite): float
{
    return $prix + $quantite; // Intentional error
}
```

`var_dump` shows that the inputs are correct.
The faulty calculation is in this function: it adds the values.

---

<!-- _class: dark -->

## Solution

Follow these steps:

1. Reproduce the problem.
2. Read the message and line number.
3. Check the syntax with `php -l`.
4. Display values with `var_dump`.
5. Find the first incorrect value.
6. Fix the line and rerun the program.

In this example, multiply the price by the quantity:

```php
return $prix * $quantite;
```

An exception can also display its trace with `getTraceAsString()`.
Xdebug can pause the program at a breakpoint.
