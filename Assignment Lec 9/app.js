// ============================================
// Gradebook Online - Lecture 08 Assignment
// ============================================

const studentsList = document.getElementById("studentsList");
const loading = document.getElementById("loading");
const errorBox = document.getElementById("error");

// ------------------------------------------------
// 1, 2, 3: Load students.json using fetch + async/await
// with loading message, friendly error, and 5s timeout
// ------------------------------------------------

async function loadStudents() {
  loading.textContent = "Loading students...";
  errorBox.textContent = "";
  studentsList.innerHTML = "";

  try {
    const response = await fetch("students.json", {
      signal: AbortSignal.timeout(5000)
    });

    if (!response.ok) {
      throw new Error(`HTTP Error: ${response.status}`);
    }

    const students = await response.json();

    students.forEach(student => {
      const div = document.createElement("div");
      div.className = "student";

      div.innerHTML = `
        <strong>${student.name}</strong>
        Email: ${student.email}<br>
        Grade: ${student.grade}
      `;

      studentsList.appendChild(div);
    });

    loading.textContent = `Loaded ${students.length} students successfully.`;

  } catch (error) {
    loading.textContent = "";

    if (error.name === "TimeoutError") {
      errorBox.textContent =
        "Sorry, loading took too long. Please try again.";
    } else {
      errorBox.textContent =
        "Sorry, we could not load the students. Please check the file and try again.";
    }

    console.error("Load students error:", error);
  }
}


// ------------------------------------------------
// 4: POST new student as JSON to JSONPlaceholder
// Show returned ID and disable button while sending
// ------------------------------------------------

const studentForm = document.getElementById("studentForm");
const addBtn = document.getElementById("addBtn");
const postStatus = document.getElementById("postStatus");

studentForm.addEventListener("submit", async function (event) {
  event.preventDefault();

  const student = {
    name: document.getElementById("name").value,
    email: document.getElementById("email").value,
    grade: Number(document.getElementById("grade").value)
  };

  addBtn.disabled = true;
  addBtn.textContent = "Sending...";
  postStatus.textContent = "";

  try {
    const response = await fetch(
      "https://jsonplaceholder.typicode.com/posts",
      {
        method: "POST",
        headers: {
          "Content-Type": "application/json"
        },
        body: JSON.stringify(student)
      }
    );

    if (!response.ok) {
      throw new Error(`HTTP Error: ${response.status}`);
    }

    const result = await response.json();

    postStatus.className = "success";
    postStatus.textContent =
      `Student sent successfully. Returned ID: ${result.id}`;

    studentForm.reset();

  } catch (error) {
    postStatus.className = "error";
    postStatus.textContent =
      "Could not send the student. Please try again.";

    console.error("POST error:", error);

  } finally {
    addBtn.disabled = false;
    addBtn.textContent = "Add Student";
  }
});


// ------------------------------------------------
// 5: Load students.json and subjects.json in parallel
// using Promise.all
// ------------------------------------------------

async function loadDataInParallel() {
  try {
    const [studentsResponse, subjectsResponse] = await Promise.all([
      fetch("students.json"),
      fetch("subjects.json")
    ]);

    if (!studentsResponse.ok || !subjectsResponse.ok) {
      throw new Error("One of the files could not be loaded.");
    }

    const [students, subjects] = await Promise.all([
      studentsResponse.json(),
      subjectsResponse.json()
    ]);

    console.log("Students:", students);
    console.log("Subjects:", subjects);

    return { students, subjects };

  } catch (error) {
    console.error("Parallel loading error:", error);
  }
}


// ------------------------------------------------
// 6 Bonus: load students twice
// once with .then()
// once with async/await
// ------------------------------------------------

function loadStudentsWithThen() {
  return fetch("students.json")
    .then(response => {
      if (!response.ok) {
        throw new Error("Could not load students.json");
      }

      return response.json();
    })
    .then(students => {
      console.log("Using .then():", students);
      return students;
    })
    .catch(error => {
      console.error(".then() error:", error);
      throw error;
    });
}


async function loadStudentsWithAsyncAwait() {
  try {
    const response = await fetch("students.json");

    if (!response.ok) {
      throw new Error("Could not load students.json");
    }

    const students = await response.json();

    console.log("Using async/await:", students);
    return students;

  } catch (error) {
    console.error("async/await error:", error);
    throw error;
  }
}


document.getElementById("thenBtn").addEventListener("click", async () => {
  const bonusResult = document.getElementById("bonusResult");

  try {
    const students = await loadStudentsWithThen();
    bonusResult.textContent =
      `.then() loaded ${students.length} students.`;
  } catch {
    bonusResult.textContent =
      ".then() could not load the students.";
  }
});


document.getElementById("asyncBtn").addEventListener("click", async () => {
  const bonusResult = document.getElementById("bonusResult");

  try {
    const students = await loadStudentsWithAsyncAwait();
    bonusResult.textContent =
      `async/await loaded ${students.length} students.`;
  } catch {
    bonusResult.textContent =
      "async/await could not load the students.";
  }
});


// ------------------------------------------------
// 7 Bonus Weather:
// City -> Open-Meteo Geocoding -> Forecast
// Two dependent requests, no API key
// ------------------------------------------------

const weatherBtn = document.getElementById("weatherBtn");
const weatherResult = document.getElementById("weatherResult");

weatherBtn.addEventListener("click", getWeather);

async function getWeather() {
  const city = document.getElementById("cityInput").value.trim();

  if (!city) {
    weatherResult.innerHTML =
      `<p class="error">Please enter a city name.</p>`;
    return;
  }

  weatherBtn.disabled = true;
  weatherBtn.textContent = "Loading...";
  weatherResult.innerHTML = `<p>Finding city...</p>`;

  try {
    // REQUEST 1: Geocoding
    const geoResponse = await fetch(
      `https://geocoding-api.open-meteo.com/v1/search?name=${encodeURIComponent(city)}&count=1&language=en&format=json`
    );

    if (!geoResponse.ok) {
      throw new Error("Geocoding request failed.");
    }

    const geoData = await geoResponse.json();

    if (!geoData.results || geoData.results.length === 0) {
      throw new Error("City not found.");
    }

    const location = geoData.results[0];

    weatherResult.innerHTML = `<p>City found. Getting forecast...</p>`;

    // REQUEST 2: Forecast depends on latitude/longitude
    const forecastResponse = await fetch(
      `https://api.open-meteo.com/v1/forecast?latitude=${location.latitude}&longitude=${location.longitude}&current=temperature_2m,relative_humidity_2m,weather_code,wind_speed_10m&timezone=auto`
    );

    if (!forecastResponse.ok) {
      throw new Error("Forecast request failed.");
    }

    const forecast = await forecastResponse.json();
    const current = forecast.current;

    weatherResult.innerHTML = `
      <div class="weather">
        <h3>${location.name}, ${location.country}</h3>
        <p><strong>Temperature:</strong> ${current.temperature_2m}°C</p>
        <p><strong>Humidity:</strong> ${current.relative_humidity_2m}%</p>
        <p><strong>Wind:</strong> ${current.wind_speed_10m} km/h</p>
        <p><strong>Weather Code:</strong> ${current.weather_code}</p>
        <small>Timezone: ${forecast.timezone}</small>
      </div>
    `;

  } catch (error) {
    weatherResult.innerHTML =
      `<p class="error">Weather error: ${error.message}</p>`;

    console.error("Weather error:", error);

  } finally {
    weatherBtn.disabled = false;
    weatherBtn.textContent = "Get Weather";
  }
};


// Start the page
loadStudents();
loadDataInParallel();
