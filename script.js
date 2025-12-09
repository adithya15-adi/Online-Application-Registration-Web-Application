$(function () {
  const submitBtn = $("#submitBtn");
  submitBtn.prop("disabled", true);

  function showError(selector, message) {
    $(selector).text(message).addClass("show");
  }
  function clearError(selector) {
    $(selector).text("").removeClass("show");
  }

  function validateField() {
    let valid = true;

    // name
    const name = $("#name").val().trim();
    if (name.length < 3) {
      showError("#nameError", "Name must be at least 3 characters.");
      $("#name").addClass("invalid shake").removeClass("valid");
      valid = false;
    } else {
      clearError("#nameError");
      $("#name").addClass("valid").removeClass("invalid");
    }

    // email
    const email = $("#email").val().trim();
    const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailPattern.test(email)) {
      showError("#emailError", "Enter a valid email address.");
      $("#email").addClass("invalid shake").removeClass("valid");
      valid = false;
    } else {
      clearError("#emailError");
      $("#email").addClass("valid").removeClass("invalid");
    }

    // phone
    const phone = $("#phone").val().trim();
    if (!/^\d{10}$/.test(phone)) {
      showError("#phoneError", "Phone must be exactly 10 digits.");
      $("#phone").addClass("invalid shake").removeClass("valid");
      valid = false;
    } else {
      clearError("#phoneError");
      $("#phone").addClass("valid").removeClass("invalid");
    }

    // course
    const course = $("#course").val();
    if (course === "") {
      showError("#courseError", "Please select a course.");
      $("#course").addClass("invalid shake").removeClass("valid");
      valid = false;
    } else {
      clearError("#courseError");
      $("#course").addClass("valid").removeClass("invalid");
    }

    // remove shake after animation
    setTimeout(() => $(".shake").removeClass("shake"), 360);

    submitBtn.prop("disabled", !valid);
    return valid;
  }

  // live validate
  $("input, select").on("input change", validateField);

  // on submit: use normal POST to submit.php which will render the formatted output
  // We also show success popup first (UX) — then redirect to the PHP-rendered page
  $("#regForm").on("submit", function (e) {
    if (!validateField()) {
      e.preventDefault();
      return;
    }

    // show success popup briefly, then allow form to submit normally
    e.preventDefault(); // prevent immediate submit
    $("#successPopup").fadeIn(220);
    $("#popupOk").one("click", function () {
      $("#successPopup").fadeOut(180, function () {
        $("#regForm")[0].submit(); // submit for real (POST to submit.php)
      });
    });
  });
});
