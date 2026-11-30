# 3.12 Proposed Data Flow

## Data Flow Diagram for Fault Reporting and Tracking

```mermaid
flowchart TB
    R["Resident"]
    A["Administrator"]

    P1(["1.0 Submit Fault Report"])
    P2(["2.0 View and Track Reports"])
    P3(["3.0 Manage and Update Reports"])

    D1[("D1 Categories")]
    D2[("D2 Reports")]
    D3[("D3 Report Updates")]

    R -->|"Category, location and description"| P1
    D1 -->|"Valid fault categories"| P1
    P1 -->|"New report with reference number"| D2
    P1 -->|"Confirmation and reference number"| R

    R -->|"Request to view own reports"| P2
    D2 -->|"Resident's reports and current statuses"| P2
    P2 -->|"Report details and current status"| R

    A -->|"Report selection, new status and optional note"| P3
    D2 -->|"Submitted reports and report details"| P3
    P3 -->|"Report details and update confirmation"| A
    P3 -->|"Updated report status"| D2
    P3 -->|"Status, note and timestamp"| D3
```

When a resident submits a fault, LocalFix checks the details, saves the report and gives the resident a unique reference number. The resident can open My Reports to see their submitted faults and their current statuses. When an administrator updates a report, LocalFix saves the current status in Reports and records the update in Report Updates.
