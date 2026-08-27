# CVCraft — PHP CV, Resume & Cover Letter Builder

A responsive, no-login document builder using PHP + HTML/CSS/JavaScript.

## Requirements
- PHP 8.0+ (PHP is used for page serving and routing; the editor is client-side)
- A web server such as Apache, Nginx or PHP's built-in server
- No database is required.

## Run locally
From the project directory:

```bash
php -S localhost:8000
```

Open:
http://localhost:8000

## Included
- Responsive black/white UI
- CV, Resume and Cover Letter modes
- Explanation of the difference between CV, resume and cover letter
- Classic, Modern and Minimal templates
- Live preview
- Start from scratch
- Import `.txt`, `.md`, `.text`
- Browser localStorage autosave
- Manual local save
- Print / Save as PDF
- Zoom controls
- Reset
- No registration/login
- Explicit privacy notice

## Privacy model
No PHP endpoint stores personal document data. The draft is held in browser localStorage. Browser data can be deleted by the user or browser, so users should export/print their final document and keep their source copy.

## Production notes
For a production deployment, add:
- stronger content-security policy and security headers
- CSRF protection if server-side forms/endpoints are added
- rate limiting if APIs are added
- server-side upload validation if supporting PDF/DOCX imports
- DOCX/PDF generation if downloadable files need to be generated server-side
- accessibility testing and automated tests
