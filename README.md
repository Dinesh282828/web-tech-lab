# Web Technology Lab: Programming Assignments

| Folder | Assignment | Built with |
|---|---|---|
| `assignment1-resume` | Resume and bio-data website (2 pages: `index.html` and `biodata.html`) | HTML, CSS, jQuery |
| `assignment2-registration` | Online registration form that prints a slip | HTML, CSS, jQuery, PHP |

## Run it on your computer

Assignment 1: open `assignment1-resume/index.html` in a browser.

Assignment 2 needs PHP:

```
cd assignment2-registration
php -S localhost:8000
```

Then open http://localhost:8000

## Hosting

Each folder is its own Vercel project, with the project's Root Directory set to
that folder. Vercel does not run PHP by itself, so `vercel.json` in assignment 2
tells it to use the community `vercel-php` runtime.
