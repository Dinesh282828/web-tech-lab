// Subtle fade-in on scroll (jQuery) + print button.
// Content is visible by default; the hidden "pre" state is added by script,
// so the page never depends on the jQuery CDN loading.
(function () {
  function printPage() { window.print(); }

  if (window.jQuery) {
    $(function () {
      var $items = $(".fade").addClass("pre");
      function reveal() {
        var bottom = $(window).scrollTop() + $(window).height();
        $items.each(function () {
          if ($(this).offset().top < bottom - 40) {
            $(this).addClass("in").removeClass("pre");
          }
        });
      }
      reveal();
      $(window).on("scroll resize", reveal);
      $("#printBtn").on("click", printPage);
    });
  } else {
    document.addEventListener("DOMContentLoaded", function () {
      var btn = document.getElementById("printBtn");
      if (btn) btn.addEventListener("click", printPage);
    });
  }
})();
