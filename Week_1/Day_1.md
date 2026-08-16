# Day 1: Introduction to Web Architecture & Environment Setup

**Date:** 16-Aug-2026
**Topic:** Fundamentals of Web Development, HTTP, MVC, and Tools.

---

## 1. Introduction to Web Development
Web development is the process of building websites and applications for the internet. It is mainly divided into two parts:
- **Frontend (Client-side):** What the user sees (HTML, CSS, JavaScript, React).
- **Backend (Server-side):** The logic and database behind the scenes (PHP, Laravel, Node.js, Python).

## 2. Client-Server Architecture
This is how the internet works!
- **Client:** Aap ka browser (Chrome, Safari, Firefox). Client hamesha "Request" bhejta hai.
- **Server:** Ek powerful computer jahan aap ki website ka code aur database rakha hota hai. Server request ko process karta hai aur "Response" (data ya webpage) wapis bhejta hai.
- *Example:* Jab aap Facebook open karti hain, toh aap ka browser (Client) Facebook ke Server ko request bhejta hai, aur Server aap ki timeline ka data wapis bhejta hai.

```mermaid
sequenceDiagram
    participant C as Client (Browser)
    participant S as Server
    C->>S: HTTP Request (e.g., GET /home)
    Note over S: Processes request,<br/>fetches data
    S-->>C: HTTP Response (e.g., HTML page)
```

## 3. HTTP / HTTPS (Hypertext Transfer Protocol)
Yeh woh language (protocol) hai jis ke zariye Client aur Server aapas mein baat karte hain.
- **HTTP:** Standard protocol hai, lekin secure nahi hota (data plain text mein jata hai).
- **HTTPS:** "S" stands for Secure. Is mein data encrypt (hide) ho kar jata hai. Aaj kal har website HTTPS use karti hai.

### Common HTTP Methods:
- `GET`: Server se data mangwana (e.g., Opening a webpage).
- `POST`: Server par naya data bhejna (e.g., Form submit karna, login karna).

## 4. MVC Architecture (Model-View-Controller)
Laravel aur takreeban tamam modern web frameworks **MVC** pattern use karte hain. Yeh code ko clean aur organized rakhne ka ek tareeqa hai:
- **Model (M):** Yeh Database se baat karta hai. Agar database se koi data lana ho ya save karna ho, toh Model karega.
- **View (V):** Yeh woh HTML/CSS hai jo user ko nazar aata hai.
- **Controller (C):** Yeh Model aur View ke darmiyan "Manager" ka kaam karta hai. User ki request pehle Controller ke paas aati hai, Controller Model se data leta hai, aur usay View ko de deta hai dikhane ke liye.

```mermaid
flowchart TD
    User([User]) -->|Clicks button / URL| C(Controller)
    C -->|Fetches Data| M[(Model)]
    M -->|Returns Data| C
    C -->|Passes Data to| V(View)
    V -->|Shows UI to| User
```


## 5. Tools We Use
- **XAMPP:** PHP code ko run karne ke liye ek server chahiye hota hai. XAMPP hamare apne PC ko ek local server bana deta hai. Is mein Apache (Server) aur MySQL (Database) dono hote hain.
- **Composer:** PHP ka "Dependency Manager" hai. Agar humen apne project mein koi bani banayi library (package) use karni ho, toh Composer usay internet se automatically download aur install kar deta hai. Laravel install karne ke liye bhi Composer use hota hai.

---

