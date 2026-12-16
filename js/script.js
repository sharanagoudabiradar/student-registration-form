// Form validation using jQuery
// (PHP also checks the data again in submit.php)

$(document).ready(function () {

    // show or hide the error message of one field
    function showError(field, isWrong) {
        const group = $(field).closest(".form-group");

        if (isWrong) {
            group.addClass("invalid");
            group.find(".error").show();
        } else {
            group.removeClass("invalid");
            group.find(".error").hide();
        }

        return !isWrong;
    }


    $("#regForm").submit(function (event) {

        const name = $("#name").val().trim();
        const usn = $("#usn").val().trim();
        const dob = $("#dob").val();
        const email = $("#email").val().trim();
        const phone = $("#phone").val().trim();
        const address = $("#address").val().trim();

        const namePattern = /^[A-Za-z ]{3,}$/;
        const usnPattern = /^[0-9][A-Za-z]{2}[0-9]{2}[A-Za-z]{2}[0-9]{3}$/;
        const emailPattern = /^[^\s@]+@[^\s@]+\.[A-Za-z]{2,}$/;
        const phonePattern = /^[6-9][0-9]{9}$/;

        let valid = true;

        valid = showError("#name", !namePattern.test(name)) && valid;
        valid = showError("#usn", !usnPattern.test(usn)) && valid;
        valid = showError("#dob", dob === "") && valid;
        valid = showError("input[name='gender']", $("input[name='gender']:checked").length === 0) && valid;
        valid = showError("#email", !emailPattern.test(email)) && valid;
        valid = showError("#phone", !phonePattern.test(phone)) && valid;
        valid = showError("#address", address.length < 5) && valid;
        valid = showError("#branch", $("#branch").val() === "") && valid;
        valid = showError("#semester", $("#semester").val() === "") && valid;
        valid = showError("input[name='skills[]']", $("input[name='skills[]']:checked").length === 0) && valid;
        valid = showError("#agree", !$("#agree").is(":checked")) && valid;

        // stop the form if something is wrong
        if (!valid) {
            event.preventDefault();
            $("html, body").animate({ scrollTop: $(".invalid").first().offset().top - 20 }, 400);
        }

    });


    // USN in capital letters
    $("#usn").on("input", function () {
        $(this).val($(this).val().toUpperCase());
    });


    // hide all errors when reset is clicked
    $("button[type='reset']").click(function () {
        $(".form-group").removeClass("invalid");
        $(".error").hide();
    });

});
