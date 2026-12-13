// jQuery powers the responsive navigation and print buttons.
$(document).ready(function () {
  // Set the current year in the footer.
  $("#year").text(new Date().getFullYear());

  // Toggle the mobile navigation menu.
  $(".menu-toggle").on("click", function () {
    $(".nav-links").toggleClass("open");
    const expanded = $(this).attr("aria-expanded") === "true";
    $(this).attr("aria-expanded", String(!expanded));
  });

  // Print the current page or save it as a PDF from the browser.
  $("#printResume, #printBiodata").on("click", function () {
    window.print();
  });
});
