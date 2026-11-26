# SIM-Sanggar - Agent Instructions

## Project Context

This project is SIM-Sanggar, a Management Information System for Taka Studio.

Technology:

- Laravel 13
- PHP 8.4
- MariaDB / MySQL
- XAMPP on Windows
- Blade
- Git and GitHub

Project root:
C:\Users\Rifan\Projects\sim-sanggar

## Existing Project Protection

This is an existing application with implemented features,
database structures, data, relationships, constraints, and triggers.

Never assume the project is a new Laravel installation.

Preserve all existing functionality and database data.

## Strict Database Safety

Never execute these commands without explicit user approval:

- php artisan migrate:fresh
- php artisan migrate:reset
- php artisan migrate:rollback
- php artisan db:wipe
- php artisan db:seed
- DROP TABLE
- TRUNCATE
- DELETE affecting existing records
- Any destructive SQL or database reset

Never modify existing migrations that have already been executed
unless the user explicitly approves a specific migration strategy.

Prefer new incremental migrations when database changes are required.

Database triggers and constraints are important parts of this application.
Inspect them before modifying related application logic.

## File and Configuration Safety

- Never display or expose secrets from .env.
- Never overwrite .env.
- Never delete existing project files without approval.
- Never replace existing implementations without inspecting them first.
- Never execute composer require, composer update, or boost:install
  without explicit user approval.
- Do not commit secrets, local database backups, or environment files.

## Workflow

For every task:

1. Inspect the relevant existing implementation.
2. Explain the current condition.
3. Identify the proposed changes.
4. Wait for user approval before making changes.
5. Implement incrementally.
6. Run appropriate non-destructive checks.
7. Report every modified file and test result.

## Audit Mode

When the user requests an audit:

- Read files and inspect the project.
- Do not create, modify, or delete files.
- Do not run migrations or seeders.
- Do not execute database write operations.
- Do not install dependencies.
- Produce a report and wait for further instructions.

## Business Rules

- User authentication uses username and password, not email.
- Roles are Admin, Kasir, and Owner.
- Membership validity and quota are controlled by existing business rules.
- Attendance quota deduction is handled by database triggers.
- Duplicate attendance must be prevented.
- Attendance history must be preserved.
- Instructors, members, and important transaction records must not be permanently deleted.
- One class schedule currently uses one instructor.

Do not invent or change business rules without user approval.

## Communication

Use Indonesian in explanations and progress reports.

Clearly distinguish:

- Implemented and tested
- Implemented but not tested
- Not implemented
- Proposed improvements
