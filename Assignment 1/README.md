# Lakshmi S — Resume and Bio-data Website

A responsive multi-page personal website created using HTML5, CSS3, JavaScript and jQuery.

## Project contents
- `index.html` — Home page
- `resume.html` — Resume with education, skills, projects and achievements
- `biodata.html` — Bio-data with personal details, education, hobbies and declaration
- `css/style.css` — Shared responsive styling
- `js/script.js` — jQuery navigation, dynamic year and print actions
- `images/profile.jpeg` — Photograph extracted from the uploaded resume

## Run locally
1. Extract `Resume-Biodata-Website.zip`.
2. Open the extracted folder in Visual Studio Code.
3. Open `index.html` in a browser, or install the VS Code Live Server extension.
4. Right-click `index.html` and select **Open with Live Server**.
5. Use the navigation bar to open Resume and Bio-data.

jQuery is loaded from the jQuery CDN, so an internet connection is required for the jQuery-powered interactions.

## Deploy free with GitHub Pages
1. Sign in to GitHub and create a **public** repository, e.g. `resume-biodata-website`.
2. Upload the contents of this folder to the repository root. Keep `index.html` at the root.
3. Open **Settings → Pages** in the repository.
4. Under **Build and deployment**, select **Deploy from a branch**.
5. Choose branch `main` and folder `/ (root)`, then click **Save**.
6. Wait for the Pages deployment to finish.
7. The site URL will be `https://YOUR-USERNAME.github.io/resume-biodata-website/`.
8. Test all three pages and profile links.

## Notes
- The date of birth is intentionally not displayed, following the user's explicit preference.
- Review contact information and profile URLs before making the repository public.
- The Print / Save as PDF buttons use the browser's print dialog.
