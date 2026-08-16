# Day 1: Introduction to Web Architecture & Environment Setup

**Date:** 11-Aug-2026
**Topic:** Fundamentals of Web Development, HTTP, MVC, and Tools.

---

## 1. Introduction to Web Development
Web development is the process of building websites and applications for the internet. It is mainly divided into two parts:
- **Frontend (Client-side):** What the user sees and interacts with (HTML, CSS, JavaScript, React).
- **Backend (Server-side):** The logic and database working behind the scenes (PHP, Laravel, Node.js, Python).

## 2. Client-Server Architecture
This is the fundamental model of how the internet operates.
- **Client:** Your web browser (Chrome, Safari, Firefox). The client always sends a "Request" to the server.
- **Server:** A powerful computer where your website's code and database are hosted. The server processes the request and sends back a "Response" (data or a webpage).
- *Example:* When you open Facebook, your browser (Client) sends a request to Facebook's Server, and the Server sends back the data for your timeline as a response.

```mermaid
sequenceDiagram
    participant C as Client (Browser)
    participant S as Server
    C->>S: HTTP Request (e.g., GET /home)
    Note over S: Processes request,<br/>fetches data
    S-->>C: HTTP Response (e.g., HTML page)
```

## 3. HTTP / HTTPS (Hypertext Transfer Protocol)
This is the standard language (protocol) used by the Client and Server to communicate with each other.
- **HTTP:** The standard protocol, but it is not secure (data is transferred as plain text).
- **HTTPS:** The "S" stands for Secure. Data is encrypted before being sent over the network. Almost all modern websites use HTTPS.

### Common HTTP Methods:
- `GET`: Used to request data from the server (e.g., Opening a webpage).
- `POST`: Used to send new data to the server (e.g., Submitting a form, logging in).

## 4. MVC Architecture (Model-View-Controller)
Laravel and almost all modern web frameworks utilize the **MVC** design pattern. It is a standardized way to keep code clean, modular, and organized:
- **Model (M):** Interacts with the database. If data needs to be fetched, saved, or updated, the Model handles it.
- **View (V):** The User Interface (UI). This is the HTML/CSS that the user actually sees.
- **Controller (C):** Acts as the "Manager" between the Model and the View. The user's request first hits the Controller, the Controller fetches required data from the Model, and then passes that data to the View to be displayed.

```mermaid
flowchart TD
    User([User]) -->|Clicks button / URL| C(Controller)
    C -->|Fetches Data| M[(Model)]
    M -->|Returns Data| C
    C -->|Passes Data to| V(View)
    V -->|Shows UI to| User
```

## 5. Tools We Use
- **XAMPP:** To run PHP code, we need a local server. XAMPP turns our PC into a local development server. It comes bundled with Apache (the web server) and MySQL (the database).
- **Composer:** The "Dependency Manager" for PHP. If we need to use an external, pre-built library (package) in our project, Composer automatically downloads and installs it from the internet. It is also required to install the Laravel framework.

---
