# VulnBlog — XSS Teaching Lab

**IMPORTANT: FOR EDUCATIONAL USE ONLY**

This repository contains an intentionally *vulnerable* PHP blog application designed to demonstrate **Stored** and **Reflected Cross-Site Scripting (XSS)** in a safe, local lab environment.

> **DO NOT** deploy this code to any public-facing server or run it on a network with other users. Use only on isolated VMs or local machines you control.

## What's included
- `index.php` — homepage that displays posts (stored XSS sink).
- `create_post.php` — create posts that store raw HTML (vulnerable).
- `post.php` / `save_comment.php` — view posts and save comments (stored XSS).
- `search.php` — reflected XSS via the `q` parameter.
- `profile.php` / `save_bio.php` — stored XSS in user bios.
- `rss.php` — RSS feed showing raw post content.
- `style.css` — simple styling.
- `data/` — initial empty JSON stores for posts, comments, profiles.

## How to run (local, safe)
1. Extract the zip and `cd` into the `vuln-blog` folder.
2. Start PHP built-in server (Linux / macOS / Windows with PHP installed):
   ```bash
   php -S 127.0.0.1:8000
   ```
3. Open your browser on the same machine to:
   ```
   http://127.0.0.1:8000
   ```

## Teaching exercises
1. **Stored XSS**: Create a post with `<script>alert('stored')</script>` in the content, then view it from the homepage and `post.php` to see script execution.
2. **Reflected XSS**: Visit `/search.php?q=<script>alert('reflected')</script>` and observe execution.
3. **Comment vector**: Add a comment containing `<img src=x onerror=alert('img')>` to a post; refresh to see the stored payload.
4. **Assess impact**: Demonstrate how cookies (non-HttpOnly) could be stolen by an injected script (do NOT perform attacks on real users).
5. **Mitigation**: Replace raw `echo $value` with `echo htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8')` and re-run the tests to observe mitigations.

## Remediation checklist (high level)
- Contextual output encoding (HTML, JS, URL, CSS contexts).
- Use `htmlspecialchars()` for HTML content.
- Apply Content Security Policy (CSP) headers.
- Mark session cookies as `HttpOnly` and `Secure`.
- Use a sanitization library (e.g., HTMLPurifier) if rich HTML is required.
- Adopt templating engines that auto-escape.

## Lab safety & ethics
- Use only on isolated test networks or VMs.
- Obtain explicit consent before testing other machines.
- This material is for defensive/security education and awareness.

## License
This project is provided for educational purposes. No warranty; use at your own risk.

