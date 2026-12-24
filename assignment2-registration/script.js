$(function () {

  const form = $("#registrationForm");

  // Turn off the browser's own error popups, because we show our own messages.
  // If JavaScript is off, this line never runs and the browser checks still work.
  form.attr("novalidate", true);

  // Nobody can be born in the future
  $("#dob").attr("max", new Date().toISOString().split("T")[0]);

  // Show a message under the field that contains the given element
  function showError(selector, message) {
    const field = $(selector).closest(".field");
    field.addClass("has-error");
    field.find(".error").text(message);
  }

  function clearErrors() {
    $(".field").removeClass("has-error");
    $(".error").text("");
  }

  // Light one window for each required question that has an answer
  function lightWindows() {
    const boxes = $("#fullName, #email, #phone, #dob, #college, #branch, #semester");
    let done = boxes.filter(function () {
      return $(this).val().trim() !== "";
    }).length;

    if ($('input[name="gender"]:checked').length > 0) {
      done = done + 1;
    }
    if ($('input[name="skills[]"]:checked').length > 0) {
      done = done + 1;
    }

    $(".window").each(function (index) {
      $(this).toggleClass("lit", index < done);
    });
    $("#doneCount").text(done);
  }

  form.on("input change", lightWindows);
  lightWindows(); // the browser may have kept old answers after "Go back"

  form.on("submit", function (event) {
    clearErrors();

    const name = $("#fullName").val().trim();
    const email = $("#email").val().trim();
    const phone = $("#phone").val().trim();

    if (name.length < 2) {
      showError("#fullName", "Enter your full name.");
    }
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
      showError("#email", "Enter a valid email, like name@example.com.");
    }
    if (!/^[6-9]\d{9}$/.test(phone)) {
      showError("#phone", "Enter a 10-digit mobile number starting with 6, 7, 8 or 9.");
    }
    if ($("#dob").val() === "" || $("#dob").val() > $("#dob").attr("max")) {
      showError("#dob", "Choose your date of birth.");
    }
    if ($('input[name="gender"]:checked').length === 0) {
      showError("#genderField", "Choose one option.");
    }
    if ($("#college").val().trim() === "") {
      showError("#college", "Enter your college name.");
    }
    if ($("#branch").val() === "") {
      showError("#branch", "Choose your branch.");
    }
    if ($("#semester").val() === "") {
      showError("#semester", "Choose your semester.");
    }
    if ($('input[name="skills[]"]:checked').length === 0) {
      showError("#skillsField", "Pick at least one skill.");
    }

    // If anything is wrong, stop the form from being sent
    const firstError = $(".has-error").first();
    if (firstError.length > 0) {
      event.preventDefault();
      firstError.find("input, select").first().trigger("focus");
    }
  });

  // Remove a field's error as soon as the user changes it
  $(".field").on("input change", function () {
    $(this).removeClass("has-error");
    $(this).find(".error").text("");
  });

  // Live character count
  $("#idea").on("input", function () {
    $("#ideaCount").text($(this).val().length);
  });

  form.on("reset", function () {
    clearErrors();
    $("#ideaCount").text(0);
    $("#doneCount").text(0);
    $(".window").removeClass("lit");
  });

});
