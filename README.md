# Innovkraft WordPress Landing Page Assignment

This repository contains the complete implementation for the WordPress assignment from Innovkraft Inc. It develops a premium landing page using a custom WordPress theme that runs instantly with **WordPress Playground** (meaning no local PHP or MySQL database installs are required on your host system).

## Core Features Implemented

1. **Carousel Banner**: 
   - A fully responsive image carousel featuring smooth transition effects.
   - Text overlays with modern gradients, call-to-actions, and background overlays for readability.
   - Navigation controls (left/right arrows) and slide indicator dots at the bottom.
   - Automatic slide transitions (every 5 seconds) which auto-reset upon manual navigation.

2. **Login & Registration (AJAX)**:
   - Designed a sleek, modern popup modal for user login and registration.
   - Built a secure, fully functional integration with WordPress Core Authentication APIs.
   - Integrated input validation, loader animations, and success/error status banners.
   - Standard Security Nonce verification included on both submission handlers to prevent Cross-Site Request Forgery (CSRF).
   - Once a user registers or logs in, the page reloads to show a personalized user profile avatar and dashboard greeting with an active logout button.

3. **WhatsApp Chat Integration**:
   - A floating green WhatsApp bubble at the bottom right.
   - Hover animations (expand and pulse ripple effects) which reveal a prompt: *"Chat with us on WhatsApp!"*.
   - Redirects visitors to a pre-defined WhatsApp link with a custom greeting message ready to send.

4. **Visual Design & User UI**:
   - Premium modern dark UI utilizing Slate, Indigo, and Purple color gradients.
   - Visual enhancements using custom variables, backdrop blur filters, and micro-interactions on links and buttons.
   - Responsive layouts optimized for desktops, tablets, and mobile phones.

---

## Technical Stack & Architecture

- **Platform**: WordPress Core (using the latest stable version).
- **Theme**: Custom theme developed from scratch (`innovkraft-theme`).
- **Database**: SQLite (managed automatically via WordPress Playground).
- **Authentication**: Native WordPress APIs:
  - `wp_create_user()` for account registration.
  - `wp_signon()` for secure user logins.
  - `wp_logout_url()` for session clearing.
- **Frontend Interaction**: Vanilla JavaScript, fetch API, CSS3 Flexbox/Grid, and responsive media queries.

---

## How to Run the Project Locally

### Prerequisites
Make sure you have **Node.js** (v18 or above) installed on your system.

### Steps to Launch
1. Open your terminal in this directory (`C:\Users\mathi\.gemini\antigravity\scratch\innovkraft-theme`).
2. Run the start command:
   ```bash
   npx @wp-playground/cli@latest start
   ```
   *Alternative:* If you want to use the package manager script, run:
   ```bash
   npm run dev
   ```

3. The Playground CLI will automatically:
   - Download the latest WordPress and boot the WebAssembly PHP engine in Node.js.
   - Read the configuration file `blueprint.json` to auto-activate the custom theme.
   - Launch your browser and open the landing page at `http://127.0.0.1:8000/`.

---

## Project Structure
```text
innovkraft-theme/
├── images/
│   ├── slide1.png          # High-resolution carousel image 1
│   ├── slide2.png          # High-resolution carousel image 2
│   └── slide3.png          # High-resolution carousel image 3
├── blueprint.json          # Automatic setup/activation blueprint
├── functions.php           # Enqueues assets & houses AJAX user auth logic
├── index.php               # HTML/PHP structure of the landing page
├── package.json            # Node dev dependencies and start script
├── README.md               # Documentation and instructions
├── script.js               # Slides, modals, forms & WhatsApp widget logic
└── style.css               # Styling, design variables and layouts
```
