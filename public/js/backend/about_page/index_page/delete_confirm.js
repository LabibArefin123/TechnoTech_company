$(document).on("click", ".delete-confirm", function (event) {
    event.preventDefault();

    const form = $(this).closest("form");

    Swal.fire({
        title: "Delete About Section?",
        text: "This action cannot be undone.",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#d9534f",
        cancelButtonColor: "#718096",
        confirmButtonText: "Yes, Delete It",
        cancelButtonText: "Cancel",
        reverseButtons: true,
        focusCancel: true,
        customClass: {
            popup: "about-delete-popup",
            confirmButton: "about-swal-confirm",
            cancelButton: "about-swal-cancel",
        },
    }).then((result) => {
        if (result.isConfirmed) {
            form.trigger("submit");
        }
    });
});
