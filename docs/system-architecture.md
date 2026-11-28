# 4.2.4 LocalFix System Architecture

```mermaid
flowchart TB
    A["Presentation Layer (Web Browser)<br/>Resident pages and admin dashboard<br/>HTML, CSS, JavaScript and Bootstrap"]
    B["Application Layer (Apache and PHP)<br/>Login, access checks and report processing<br/>Runs locally in XAMPP"]
    C["Database Layer (MySQL)<br/>Users, Categories, Reports and Report Updates"]

    A -->|"Sends a request"| B
    B -->|"Returns a page or confirmation"| A
    B -->|"Sends an SQL query"| C
    C -->|"Returns the query result"| B
```

LocalFix uses three layers. The presentation layer is what residents and admins see in their web browser. The application layer uses PHP to check who is logged in, validate forms and process requests. The database layer stores user accounts, fault categories, reports and status updates.

For example, when a resident reports a pothole, PHP checks the form details and saves the report in the database. The resident then gets a confirmation with their report reference number.
