# Gradebook Online

## Files
- index.html
- style.css
- app.js
- students.json
- subjects.json

## How to run
Because `fetch()` does not work correctly from `file://` in many browsers,
run the project with a Live Server.

### VS Code
1. Open this folder in VS Code.
2. Install/use Live Server.
3. Right-click `index.html`.
4. Choose `Open with Live Server`.

## Assignment coverage
1. students.json + fetch + async/await
2. Loading message + friendly error + response.ok
3. AbortSignal.timeout(5000)
4. POST JSON to JSONPlaceholder + returned ID + disabled button
5. Promise.all for students.json + subjects.json
6. Bonus: .then() and async/await versions
7. Bonus: Open-Meteo geocoding -> forecast using two dependent requests
