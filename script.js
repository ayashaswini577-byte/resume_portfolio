$(function () {
  const $form = $("#appForm");
  const $submitBtn = $("#submitBtn");
  const $formMessage = $("#formMessage");
  const $resultSection = $("#result-section");
  const $formSection = $("#form-section");
  const $resultCard = $("#resultCard");

  function showMessage(text, isError = false) {
    $formMessage.text(text).css("color", isError ? "#b91c1c" : "#0f5132");
  }

  // Simple client-side validation helper
  function validateForm() {
    const name = $("#fullname").val().trim();
    const email = $("#email").val().trim();
    const phone = $("#phone").val().trim();
    if (!name) { showMessage("Please enter full name.", true); $("#fullname").focus(); return false; }
    if (!email) { showMessage("Please enter a valid email.", true); $("#email").focus(); return false; }
    if (!phone) { showMessage("Please enter a phone number.", true); $("#phone").focus(); return false; }
    return true;
  }

  $form.on("submit", function (e) {
    e.preventDefault();
    $formMessage.text("");
    if (!validateForm()) return;

    // disable button while submitting
    $submitBtn.prop("disabled", true).text("Submitting...");

    // Gather form data
    const formData = $form.serialize();

    // POST via AJAX to PHP endpoint
    $.ajax({
      url: "submit.php",
      method: "POST",
      data: formData,
      dataType: "html",
      success: function (responseHtml) {
        // On success, inject returned formatted HTML and display
        $resultCard.html(responseHtml);
        $formSection.addClass("hidden");
        $resultSection.removeClass("hidden");
        showMessage("");
      },
      error: function (xhr, status, err) {
        showMessage("Submission failed. Please try again or contact admin. (" + status + ")", true);
      },
      complete: function () {
        $submitBtn.prop("disabled", false).text("Submit Application");
      }
    });
  });

  // reset -> clear messages
  $("#resetBtn").on("click", function () {
    $formMessage.text("");
  });

  // edit/new application
  $("#editBtn").on("click", function () {
    $resultSection.addClass("hidden");
    $formSection.removeClass("hidden");
    $form[0].reset();
    $("html,body").animate({ scrollTop: 0 }, 300);
  });

  // print
  $("#printBtn").on("click", function () {
    // open print dialog for only the result card
    const printWindow = window.open("", "_blank", "width=900,height=700");
    const doc = printWindow.document;
    const html = `
      <html>
      <head>
        <title>Application Print</title>
        <meta charset="utf-8" />
        <style>
          body{font-family: Arial, Helvetica, sans-serif;padding:20px}
          .card{border:1px solid #e6e9ef;padding:18px;border-radius:8px;max-width:800px;margin:0 auto}
          h2{margin-top:0}
          .row{margin-bottom:10px}
          .label{font-weight:700;color:#333}
        </style>
      </head>
      <body>
        <div class="card">
          ${$resultCard.html()}
        </div>
      </body>
      </html>`;
    doc.open();
    doc.write(html);
    doc.close();
    printWindow.focus();
    setTimeout(() => printWindow.print(), 400);
  });
});
