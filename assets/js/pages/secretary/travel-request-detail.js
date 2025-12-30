// Ensure jQuery is loaded before executing
if (typeof jQuery === "undefined") {
	console.error("jQuery is not loaded");
} else {
	var $ = jQuery;

	$(document).ready(function () {
		$("#btn-reject-submit").click(function () {
			const id = $("#travel_request_id").val();
			const employee_id = $("#employee_id").val();
			const notes = $("#reject_reason").val();
			const apiUrl = appUrl + "secretary/travel_request/" + id + "/cancel";

			if (notes == "") {
				Swal.fire({
					icon: "error",
					title: "Oops...",
					text: "Harap masukkan alasan pembatalan!",
				});
				return;
			}

			Swal.fire({
				title: "Apakah Anda yakin?",
				icon: "warning",
				showCancelButton: true,
				confirmButtonColor: "#3085d6",
				cancelButtonColor: "#d33",
				confirmButtonText: "Ya, Batalkan!",
			}).then((result) => {
				if (!result.isConfirmed) return;
				$.ajax({
					url: apiUrl,
					type: "POST",
					data: { id, employee_id, notes },
					success: function (response) {
						if (response && response.success) {
							Swal.fire({
								icon: "success",
								title: "Sukses",
								text: "Pengajuan berhasil dibatalkan",
							});
							setTimeout(function () {
								window.location.reload();
							}, 1500);
						} else {
							Swal.fire({
								icon: "error",
								title: "Oops...",
								text: (response && response.message) || "Terjadi kesalahan",
							});
						}
					},
				});
			});
		});

		// Handle "Unggah Bukti" button click to open file input
		$(document).on("click", ".btn-upload-proof", function () {
			let fileInput = $(this).siblings('input[type="file"]');
			fileInput.click();
		});

		// Handle file selection
		$(document).on("change", 'input[type="file"]', function () {
			let fileName = $(this).val().split("\\").pop();
			if (fileName) {
				// Show file name and add visual feedback
				let button = $(this).siblings(".btn-upload-proof");
				button
					.text("✓ " + fileName)
					.addClass("btn-success")
					.removeClass("btn-primary");

				// Reset after 3 seconds
				setTimeout(function () {
					button
						.text("Unggah Bukti")
						.removeClass("btn-success")
						.addClass("btn-primary");
				}, 3000);
			}
		});
	});
}
