# GDPR Component for Open Source Social Network (OSSN)

An easy-to-use plugin for administrators to configure cookie consent on their OSSN website and maintain compliance by logging user consent.

---

## Presentation: Feature Overview & User Journey

### 1. The Welcome Screen and Cookie Banner

This is the default experience for a new, unauthenticated visitor to your OSSN site.

<img src="./images/image_0.png" width="800" alt="OSSN Welcome Screen with Cookie Banner">

* **Description:** When a guest arrives, a clean, un-intrusive banner appears at the bottom of the landing page. It provides clear "Accept All", "Reject Non-Essential", and "Customise" options. The presentation of this banner is key to building trust immediately.
* **Slide Context:** Start by showing the user's first point of interaction with your site and how compliance is integrated seamlessly into the existing 'Open Source Social Network' branding.

---

### 2. Standard Policy Links (Privacy)

The plugin allows you to direct users to standard placeholder or existing pages for mandatory legal documentation.

<img src="images/image_1.png" width="800" alt="OSSN Privacy Policy Page">

* **Description:** This view confirms that essential pages like the Privacy Policy are accessible directly from the footer and navigation, even before login.
* **Slide Context:** Demonstrating the availability of the legal frameworks that the cookie banner references.

---

### 3. Detailed Cookie Information & User Interaction

When a user clicks 'Customise' on the initial banner, they are taken to a dedicated, detailed view.

<img src="images/image_2.png" width="800" alt="OSSN Cookie Policy Detailed View">

* **Description:** The user is now on a dedicated `/cookie-policy` page. It provides granular transparency. Note that the dynamic banner (seen in Image 0) is still present while they make their choices.
* **Slide Context:** Showcasing the level of transparency and detail available to users who wish to manage specific categories.

---

### 4. User Consent Action

This is the moment the user makes their selection and submits their choice.

<img src="images/image_3.png" width="800" alt="OSSN Cookie Consent Confirmation Message">

* **Description:** A successful action (e.g., clicking 'Accept All' or saving detailed preferences) triggers a clear confirmation. A green notification appears at the top: *"Your cookie preferences have been saved."*
* **Slide Context:** Closing the loop for the end-user journey and validating that their choice has been captured.

---

### 5. Backend Administration: Navigation

Now, shifting perspective to the site administrator's view.

<img src="images/image_4.png" width="800" alt="OSSN Admin Dashboard Configure Menu">

* **Description:** The component integrates directly into the OSSN backend. Administrators navigate to the Dashboard and find the 'GDPR Settings' available directly under the 'Configure' main menu.
* **Slide Context:** Highlighting how easy it is for an admin to locate the controls needed to manage the plugin.

---

### 6. Admin Panel: Customization and Consent Logging

This is where the magic happens—configuring the frontend experience and accessing compliance logs.

<img src="images/image_5.png" width="800" alt="OSSN Admin GDPR Configuration Panel">

* **Description:** This powerful panel lets the administrator control every aspect of the GDPR experience:
    * **Cookie Banner Text:** Write custom headings and body copy (e.g., 'We use cookies').
    * **Colors:** Define the background, text, and primary button colors (shown with the red-pink color selector) to match site branding.
    * **Cookie Categories:** Turn 'Analytics' and 'Marketing' categories on/off and define their labels and descriptions.
    * **[Crucial Feature Highlight]: Consent Logging.** While not shown in this specific screen, this is the interface where admins would access the reports that **log all user consents**, a critical requirement for GDPR compliance.
* **Slide Context:** Demonstrating the robust, granular controls available to site owners for compliance management.

---

## Deployment and Setup

1.  Clone this repository.
2.  Follow the standard [OSSN Component installation guides](https://www.opensource-socialnetwork.org/wiki/view/1101/how-to-install-an-ossn-component).
3.  Navigate to your OSSN Admin Panel > Configure > GDPR Settings to customize your banner and review user logs.