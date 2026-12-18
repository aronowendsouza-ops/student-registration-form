$(document).ready(function () {
  $("#registrationForm").on("submit", function (event) {
    event.preventDefault();
    const form = this;
    if (!form.checkValidity()) {
      form.reportValidity();
      return;
    }
    const formData = new FormData(form);
    const fields = [
      ["Full Name", "name"], ["Email Address", "email"], ["Phone Number", "phone"],
      ["Date of Birth", "dob"], ["Gender", "gender"], ["Course", "course"], ["Address", "address"]
    ];
    let output = "";
    fields.forEach(function (field) {
      const value = formData.get(field[1]) || "";
      output += '<div class="detail"><strong>' + field[0] + ':</strong> ' +
        $("<div>").text(value).html() + '</div>';
    });
    $("#submittedDetails").html(output);
    $("#successBox").removeClass("hidden");
    $("#successBox")[0].scrollIntoView({ behavior: "smooth" });
    const encoded = new URLSearchParams(formData).toString();
    fetch("/", {
      method: "POST",
      headers: { "Content-Type": "application/x-www-form-urlencoded" },
      body: encoded
    }).catch(function () {});
  });
});