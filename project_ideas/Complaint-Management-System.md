
# Project Proposal: POF Employee Complaint Management System 

## 1. Project Overview 


|**Project Name** | POF Employee Complaint Management System (POF-ECMS)|

---

## 2. Problem Statement 

### Current Situation 
 | Problem | Detail | Impacts |
 |--------|--------|---------|
 | **Manual Process** | Employees report issues via email, phone, or physically | Complaints get lost or ignored |
| **No Tracking** | Employees don't know the status of their complaint | Frustration, lack of trust |
| **No Accountability** | No specific person assigned to resolve issues | Delayed resolution |
| **No Data** | Management has no visibility into recurring issues | Poor decision making |
| **No Prioritization** | Urgent and normal complaints are treated equally | Critical issues are delayed |
| **Slow Resolution** | Average resolution time is 5–7 days | Low employee satisfaction |

### Real-World Scenario

 *"An employee's system crashes. He sends an email to IT support. The email gets buried in hundreds of daily emails. He follows up after 3 days. No one knows who was assigned. The issue takes 7 days to resolve."*

 ## 3. Proposed Solution

### What We Are Building

A **web-based complaint management system** where:

- Employees can **submit** complaints online
- Admin can **assign** complaints to support staff
- Status is **tracked** in real-time
- **Reports and analytics** help management make better decisions

### Key Features

| Feature | Description | Benefit |
|---------|-------------|---------|
| **Multi-Role Authentication** | Admin, Employee, Support Staff | Controlled access |
| **Complaint Submission** | Title, category, priority, description, file attachment | Easy reporting |
| **Status Tracking** | Pending → In-Progress → Resolved → Closed | Transparency |
| **Assignment** | Admin assigns to support staff | Accountability |
| **Comments** | Add notes or updates on complaints | Better communication |
| **File Upload** | Attach screenshots or documents | Evidence sharing |
| **Dashboard** | Charts for total, pending, resolved, category-wise complaints | Data insights |
| **Search & Filter** | Search by title, status, category, date | Easy navigation |
| **Email Notifications** | Auto-email when status changes | Users stay informed |
| **REST API** | For future mobile app integration | Scalability |

---

## 4. User Roles & Permissions

| Role | Permissions |
|------|-------------|
| **Employee** | Submit complaint, view own complaints, track status, add comments |
| **Support Staff** | View assigned complaints, update status, add comments, resolve complaints |
| **Admin** | All of the above + assign complaints, manage categories, manage users, view reports |