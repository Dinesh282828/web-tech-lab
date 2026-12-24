$(function () {

  // 1. Highlight the menu link of the page we are on
  let currentPage = window.location.pathname.split("/").pop();
  if (currentPage === "") {
    currentPage = "index.html";
  }
  $('nav a[href="' + currentPage + '"]').addClass("current");

  // 2. Dark mode, remembered between pages with localStorage
  function setTheme(theme) {
    $("body").toggleClass("dark", theme === "dark");
    $("#themeButton").text(theme === "dark" ? "Light" : "Dark");
    localStorage.setItem("theme", theme);
  }

  if (localStorage.getItem("theme") === "dark") {
    setTheme("dark");
  }

  $("#themeButton").on("click", function () {
    if ($("body").hasClass("dark")) {
      setTheme("light");
    } else {
      setTheme("dark");
    }
  });

  // 3. Project details start closed and slide open on click
  // (no sliding for people who turned animations off in their settings)
  $.fx.off = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
  $(".project-details").hide();

  $(".project-title").on("click", function () {
    $(this).toggleClass("open");
    $(this).attr("aria-expanded", $(this).hasClass("open"));
    $(this).closest(".project").find(".project-details").slideToggle(200);
  });

  // 4. Print button
  $("#printButton").on("click", function () {
    window.print();
  });

});
