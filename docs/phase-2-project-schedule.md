# 2.5 LocalFix Project Schedule

## 2.5.1 Gantt Chart

```mermaid
gantt
    title LocalFix Proposed Project Schedule
    dateFormat YYYY-MM-DD
    axisFormat Day %j

    section Planning and setup
    Requirements and planning :plan, 2026-01-01, 2d
    Database setup :db, after plan, 2d

    section Development
    Registration and login :auth, after db, 3d
    Fault reporting :fault, after auth, 3d
    Resident report tracking :track, after fault, 2d
    Admin dashboard :admin, after fault, 3d

    section Testing and documentation
    System testing :test, after track admin, 3d
    Final documentation :docs, after test, 2d
```

The Gantt chart shows a proposed 18-day schedule. Day 1 represents the start of the project, and the durations are estimates. After fault reporting is ready, the team can work on resident report tracking and the admin dashboard at the same time. Testing starts once both are ready.

## 2.5.2 PERT Diagram

```mermaid
flowchart TD
    A["Requirements and planning (2 days)"] --> B["Database setup (2 days)"]
    B --> C["Registration and login (3 days)"]
    C --> D["Fault reporting (3 days)"]
    D --> E["Resident report tracking (2 days)"]
    D --> F["Admin dashboard (3 days)"]
    E --> G["System testing (3 days)"]
    F --> G
    G --> H["Final documentation (2 days)"]
```

The critical path goes through planning, database setup, registration and login, fault reporting, the admin dashboard, system testing and final documentation. It takes 18 days. Testing must wait for both development tasks, and the admin dashboard takes one day longer than resident report tracking.
