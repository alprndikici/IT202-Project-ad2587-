// user list
const movingRepresentatives = [
  {
    firstName: "Steve",
    lastName: "Jobs",
    password: "$A1b2c",
    id: "1001",
    phone: "201-555-0101 ext 101",
    email: "steve.jobs@apple.com"
  },
  {
    firstName: "Mete",
    lastName: "Han",
    password: "#Z9y8x",
    id: "1002",
    phone: "201 555 0102 ext 102",
    email: "mete.han@turk.com"
  },
  {
    firstName: "Alperen",
    lastName: "Dikici",
    password: "@Pass1",
    id: "2587",
    phone: "201-444-5555 ext 999",
    email: "ad2587@njit.edu"
  },
  {
    firstName: "Atilla",
    lastName: "Turk",
    password: "!T800m",
    id: "1003",
    phone: "973-555-1234 ext 204",
    email: "atilla@turk.com"
  },
  {
    firstName: "Bruce",
    lastName: "Wayne",
    password: "$Bat7k",
    id: "1004",
    phone: "609-555-9876 ext 007",
    email: "bruce@wayne.com"
  },
  {
    firstName: "Muhammad",
    lastName: "Ali",
    password: "&Wom3a",
    id: "1005",
    phone: "212 555 4321 ext 505",
    email: "mali@boxing.com"
  },
  {
    firstName: "Malcolm",
    lastName: "X",
    password: "*Sup1s",
    id: "1006",
    phone: "212-555-7788 ext 111",
    email: "malcolmx@history.com"
  },
  {
    firstName: "Abraham",
    lastName: "Lincoln",
    password: "%Fst9p",
    id: "1007",
    phone: "555-123-4567 ext 333",
    email: "alincoln@central.edu"
  },
  {
    firstName: "Elon",
    lastName: "Musk",
    password: "#Grn4l",
    id: "1008",
    phone: "312-555-8899 ext 777",
    email: "elon.musk@spacex.com"
  },
  {
    firstName: "LeBron",
    lastName: "James",
    password: "!Sea2q",
    id: "1009",
    phone: "732 555 6677 ext 404",
    email: "lebron.james@nba.com"
  }
];

// DOM References
const form = document.getElementById("mouLoginForm");
const repFirstName = document.getElementById("repFirstName");
const repLastName = document.getElementById("repLastName");
const repPassword = document.getElementById("repPassword");
const repID = document.getElementById("repID");
const repPhone = document.getElementById("repPhone");
const repEmail = document.getElementById("repEmail");
const emailConfirmCheck = document.getElementById("emailConfirmCheck");
const repTransaction = document.getElementById("repTransaction");
const badgeEmail = document.getElementById("badgeEmail");
const togglePasswordBtn = document.getElementById("togglePasswordBtn");
const resetBtn = document.getElementById("resetBtn");

// password toggle functionality
togglePasswordBtn.addEventListener("click", function () {
  if (repPassword.type === "password") {
    repPassword.type = "text";
    this.innerHTML = `
      <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2">
        <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path>
        <line x1="1" y1="1" x2="23" y2="23"></line>
      </svg>
    `;
  } else {
    repPassword.type = "password";
    this.innerHTML = `
      <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2">
        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
        <circle cx="12" cy="12" r="3"></circle>
      </svg>
    `;
  }
});

// Checkbox Email REQUIRED
emailConfirmCheck.addEventListener("change", function () {
  if (this.checked) {
    badgeEmail.classList.remove("hidden-badge");
    badgeEmail.classList.add("visible-badge");
  } else {
    badgeEmail.classList.add("hidden-badge");
    badgeEmail.classList.remove("visible-badge");
    repEmail.classList.remove("field-error");
  }
});

// Form Submit (updated)
form.addEventListener("submit", function (e) {
  if (!validate()) {
    e.preventDefault();
  }
});

// Reset Button
resetBtn.addEventListener("click", function () {
  form.reset();
  badgeEmail.classList.add("hidden-badge");
  badgeEmail.classList.remove("visible-badge");
  clearErrors();
  repPassword.type = "password";
  togglePasswordBtn.innerHTML = `
    <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2">
      <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
      <circle cx="12" cy="12" r="3"></circle>
    </svg>
  `;
});

function clearErrors() {
  const inputs = [repFirstName, repLastName, repPassword, repID, repPhone, repEmail];
  inputs.forEach((input) => input.classList.remove("field-error"));
}

function displayError(element, message) {
  clearErrors();
  element.classList.add("field-error");
  alert(message);
  element.focus();
}

/**
 * 1. FUNCTION: validate()
 */
function validate() {
  clearErrors();

  const fName = repFirstName.value.trim();
  const lName = repLastName.value.trim();
  const pw = repPassword.value;
  const idVal = repID.value.trim();
  const phoneVal = repPhone.value.trim();
  const emailVal = repEmail.value.trim();
  const isEmailReq = emailConfirmCheck.checked;

  // 1. First Name
  const nameRegex = /^[A-Za-z]+([ '-][A-Za-z]+)*$/;
  if (!nameRegex.test(fName)) {
    displayError(
      repFirstName,
      "Moving Representative's First Name must contain only valid letters. Please re-enter."
    );
    return false;
  }

  // 2. Last Name
  if (!nameRegex.test(lName)) {
    displayError(
      repLastName,
      "Moving Representative's Last Name must contain only valid letters. Please re-enter."
    );
    return false;
  }

  // 3. Password
  const specialChars = "!@#$%^&*()_+\\-=\\[\\]{};':\"\\\\|,.<>\\/?";
  const startsWithSpecial = new RegExp("^[" + specialChars + "]");
  const hasUpper = /[A-Z]/;
  const hasDigit = /[0-9]/;
  const hasSpecial = new RegExp("[" + specialChars + "]");

  if (
    pw.length === 0 ||
    pw.length > 7 ||
    !startsWithSpecial.test(pw) ||
    !hasUpper.test(pw) ||
    !hasDigit.test(pw) ||
    !hasSpecial.test(pw)
  ) {
    displayError(
      repPassword,
      "Password must be at most 7 characters long, start with a special character, and contain at least 1 uppercase letter, 1 special character, and 1 number (e.g., $A1b2c). Please re-enter."
    );
    return false;
  }

  // 4. ID
  const idRegex = /^[0-9]{4}$/;
  if (!idRegex.test(idVal)) {
    displayError(
      repID,
      "Moving Representative's ID should consist of only numbers and be 4 digits in length. Please re-enter."
    );
    return false;
  }

  // 5. Phone
  const phoneRegex = /^(\d{3}[- ]\d{3}[- ]\d{4})\s+(ext|ext\.)\s+\d+$/i;
  if (!phoneRegex.test(phoneVal)) {
    displayError(
      repPhone,
      "Phone number must consist of 10 digits delineated by spaces or dashes, followed by an extension (e.g., 111-111-1111 ext 123 or 111 111 1111 ext 123). Please re-enter."
    );
    return false;
  }

  // 6. Email
  if (isEmailReq) {
    const emailRegex = /^[^@\s]+@[^@\s]+\.[A-Za-z]{2,5}$/;
    if (!emailRegex.test(emailVal)) {
      displayError(
        repEmail,
        "Email confirmation was requested. Please enter a valid email containing an '@' followed by a period and a domain between 2 to 5 characters (e.g., user@domain.com). Please re-enter."
      );
      return false;
    }
  }

  // Validation successful (updated)
  return true;
}

/**
 * 2. FUNCTION: verify()
 */
function verify() {
  const fName = repFirstName.value.trim();
  const lName = repLastName.value.trim();
  const pw = repPassword.value;
  const idVal = repID.value.trim();
  const phoneVal = repPhone.value.trim();
  const emailVal = repEmail.value.trim();
  const isEmailReq = emailConfirmCheck.checked;
  const transaction = repTransaction.value;

  const match = movingRepresentatives.find((rep) => {
    const isName =
      rep.firstName.toLowerCase() === fName.toLowerCase() &&
      rep.lastName.toLowerCase() === lName.toLowerCase();
    const isPw = rep.password === pw;
    const isId = rep.id === idVal;
    const isPhone = rep.phone.replace(/\s+/g, " ") === phoneVal.replace(/\s+/g, " ");

    let isMail = true;
    if (isEmailReq) {
      isMail = rep.email.toLowerCase() === emailVal.toLowerCase();
    }

    return isName && isPw && isId && isPhone && isMail;
  });

  if (match) {
    alert(
      `Welcome, ${match.firstName} ${match.lastName}! You have entered the system to perform: ${transaction}.`
    );
  } else {
    alert(
      `An account for Moving Representative ${fName} ${lName} cannot be found. Please check your credentials.`
    );
  }
}