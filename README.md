# 👥 CoreHR – Enterprise Human Resource Information System (Legacy PHP/MySQL)

CoreHR is a full-featured **Human Resource Information System (HRIS)** I designed and developed to unify HR workflows into a single integrated platform.  

It supported **employee lifecycle management, payroll, attendance, assets, and compliance reporting**, providing an **ERP-grade experience** for organizations.  

> ⚠️ **Note**: This is a legacy codebase (PHP + MySQLi). The repository is shared for **portfolio and historical value only**. All data has been stripped; only schema and safe code remain.

---

## ✨ Features

**1. Dashboard**

**2. Employee Management**
- List of Employees  
  - By Department & Position  
  - By Contract & Pay Period  
  - By Hired Date & Tenure  
- Employee Details  
  - Employment Details & History  
  - Basic Information  
    - Personal Information  
    - Family Background  
    - Education Background  
    - Dependents  
    - Emergency Contact Person  
  - Work Experience  
    - Work History  
    - Learning & Development / Trainings  
  - Time Keeping  
    - Attendance Details  
    - Allowed/Unallowed Absences  
    - Total Unpaid Leaves  
    - Monthly Rest Days (variable)  
    - Summary of Leave Credits  
  - Payroll  
    - Bank Details  
    - Employee Benefits  
    - Wages & Premiums  
  - Issued Company Assets  
  - Attachments  
- Employee Promotions  
- Employee Separations  
- Disciplinary Actions  

**3. Payroll Management**
- Time Keeping  
- Employees' Output (for output-based payments)  
- Overtime  
- Leave Applications  
- Leave Credits  
- Loans  
- Disbursements  
- Employee Benefits  
- Adjustments, etc.  
- Government Contributions, etc.  
- Payrolls  
- Payroll Reports  

**4. Assets Management**

**5. Reports**
- Employee Management Reports  
- Payroll Management Reports  
- Asset Management Reports  

---

## 🗄 Database (Schema-Only)

The repo includes **`corehr_schema.sql`** with `CREATE TABLE` statements only.  
No production data is included.

---

## 🚀 Quick Start (with Docker)

Clone the repo and run:

```bash
docker-compose up --build
```

Open:

- **App** → http://localhost:8080  
- **Adminer** → http://localhost:8081  
  (Server: `mysql`, User: corehr_user, Pass: change_me, DB: corehr)

Since no data is provided, the app pages requiring login/data will show empty states.  
This repo focuses on **architecture and schema**.

---

## 🔐 Security & Data Notes

- No production data is included.  
- All credentials/secrets/uploads/vendors are removed or gitignored.  
- Code reflects legacy practices (MySQLi, md5, procedural PHP).  
- In modern projects I use `password_hash`, prepared statements/ORM, CI/CD, and cloud-native services.

---

## 🛠 Vendors

- `tcpdf/` (PDF generation) and `vendors/` (3rd-party libs) are excluded to keep the repo slim.  
- They can be reinstalled via Composer or added manually if needed.

---

## 🔮 Modernization Notes (what I’d do today)

- **API**: Node.js + TypeScript (Nest/Express), RBAC, audited endpoints.  
- **Frontend**: React/Next.js with role-based UI and form validation.  
- **DB layer**: Prisma/TypeORM; unify HR, payroll, and attendance data models.  
- **Cloud**: AWS RDS, S3 for employee documents, CloudFront, containerized deploy.  
- **CI/CD**: GitHub Actions (lint/test/build/deploy).  
- **Observability**: metrics, logs, error tracking.

---

## 👤 Author

**Jeff Martin Abayon**  
[LinkedIn](https://www.linkedin.com/in/jeff-martin-abayon-calgary/) | [GitHub](https://github.com/jmjabayon928)

---
