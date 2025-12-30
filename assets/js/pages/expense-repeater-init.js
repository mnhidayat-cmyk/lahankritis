$(document).ready(function () {
	// Handle generate claims button
	$(document).on("click", "#btn-generate-claims", function (e) {
		e.preventDefault();

		var travelRequestId = $(this).data("travel-request-id");
		var btn = $(this);

		// Show loading state
		btn.prop("disabled", true);
		btn.html(
			'<span class="spinner-border spinner-border-sm me-2"></span>Loading...'
		);

		// Hit endpoint to generate claims
		$.ajax({
			url: "/secretary/generate_claims/" + travelRequestId,
			type: "GET",
			dataType: "json",
			success: function (response) {
				if (response.success) {
					Swal.fire({
						icon: "success",
						title: "Sukses",
						text: response.message + " (" + response.generated_count + " item)",
						buttonsStyling: false,
						confirmButtonText: "OK",
						customClass: {
							confirmButton: "btn btn-primary",
						},
					}).then(() => {
						location.reload();
					});
				} else {
					Swal.fire({
						icon: "error",
						title: "Error",
						text: response.message,
						buttonsStyling: false,
						confirmButtonText: "OK",
						customClass: {
							confirmButton: "btn btn-primary",
						},
					});
					btn.prop("disabled", false);
					btn.html(
						'<i class="ki-outline ki-plus-square fs-2"></i> Input Rincian Keuangan'
					);
				}
			},
			error: function (xhr, status, error) {
				var errorMsg = "Terjadi kesalahan";
				if (xhr.responseJSON && xhr.responseJSON.message) {
					errorMsg = xhr.responseJSON.message;
				}

				Swal.fire({
					icon: "error",
					title: "Error",
					text: errorMsg,
					buttonsStyling: false,
					confirmButtonText: "OK",
					customClass: {
						confirmButton: "btn btn-primary",
					},
				});
				btn.prop("disabled", false);
				btn.html(
					'<i class="ki-outline ki-plus-square fs-2"></i> Input Rincian Keuangan'
				);
			},
		});
	});

	// Initialize repeater for expense items
	$("#kt_expense_repeater").repeater({
		initEmpty: false,

		show: function () {
			$(this).slideDown();

			// Re-init tooltips
			$('[data-bs-toggle="tooltip"]').tooltip();
		},

		hide: function (deleteElement) {
			Swal.fire({
				text: "Apakah Anda yakin ingin menghapus item ini?",
				icon: "warning",
				buttonsStyling: false,
				showCancelButton: true,
				confirmButtonText: "Hapus",
				cancelButtonText: "Batal",
				customClass: {
					confirmButton: "btn btn-danger",
					cancelButton: "btn btn-secondary",
				},
			}).then((result) => {
				if (result.isConfirmed) {
					$(this).slideUp(deleteElement);
				}
			});
		},

		ready: function () {
			// Init tooltips
			$('[data-bs-toggle="tooltip"]').tooltip();
		},

		isFirstItemUndeletable: false,
	});

	// Format currency on amount change
	$(document).on("change", 'input[name*="[amount]"]', function () {
		var value = $(this).val();
		if (value) {
			var formatted = new Intl.NumberFormat("id-ID", {
				style: "currency",
				currency: "IDR",
				minimumFractionDigits: 0,
			}).format(value);
			$(this).closest("tr").find("[data-total]").text(formatted);
		}
	});
});
