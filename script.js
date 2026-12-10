$(function () {
  const $form = $("#registrationForm");
  const $message = $("#formMessage");

  // jQuery validation before sending the form to PHP.
  $form.on("submit", function (event) {
    const phone = $('input[name="phone"]').val().trim();

    if (!this.checkValidity()) {
      event.preventDefault();
      this.reportValidity();
      return;
    }

    if (!/^[0-9]{10}$/.test(phone)) {
      event.preventDefault();
      $message.text("Please enter a valid 10-digit mobile number.");
      $('input[name="phone"]').focus();
      return;
    }

    $message.text("Submitting your application...");
  });

  // Do not allow a future date of birth.
  const today = new Date().toISOString().split("T")[0];
  $('input[name="dob"]').attr("max", today);
});
