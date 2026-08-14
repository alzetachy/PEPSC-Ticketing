import "./bootstrap";

document.addEventListener("DOMContentLoaded", () => {
    /*
    |--------------------------------------------------------------------------
    | Sidebar
    |--------------------------------------------------------------------------
    */

    const sidebar = document.getElementById("sidebar");
    const sidebarOverlay =
        document.getElementById("sidebar-overlay");

    const sidebarOpenButton =
        document.getElementById("sidebar-open");

    const sidebarCloseButton =
        document.getElementById("sidebar-close");

    function openSidebar() {
        if (!sidebar) return;

        sidebar.classList.remove("-translate-x-full");

        if (sidebarOverlay) {
            sidebarOverlay.classList.remove("hidden");
        }

        document.body.classList.add("overflow-hidden");
    }

    function closeSidebar() {
        if (!sidebar) return;

        sidebar.classList.add("-translate-x-full");

        if (sidebarOverlay) {
            sidebarOverlay.classList.add("hidden");
        }

        document.body.classList.remove("overflow-hidden");
    }

    if (sidebarOpenButton) {
        sidebarOpenButton.addEventListener(
            "click",
            openSidebar
        );
    }

    if (sidebarCloseButton) {
        sidebarCloseButton.addEventListener(
            "click",
            closeSidebar
        );
    }

    if (sidebarOverlay) {
        sidebarOverlay.addEventListener(
            "click",
            closeSidebar
        );
    }


    /*
    |--------------------------------------------------------------------------
    | Ticket Price Calculator
    |--------------------------------------------------------------------------
    */

    const quantityInput =
        document.getElementById("ticket_quantity");

    const unitPriceElement =
        document.getElementById("unit_price");

    const totalPriceElement =
        document.getElementById("total_price");

    const paymentSection =
        document.getElementById("payment-section");

    const purchaseForm =
        document.getElementById("purchase-form");

    if (
        quantityInput &&
        unitPriceElement &&
        totalPriceElement
    ) {
        const unitPrice =
            Number(
                unitPriceElement.dataset.price
            );

        function formatRupiah(value) {
            return new Intl.NumberFormat(
                "id-ID",
                {
                    style: "currency",
                    currency: "IDR",
                    minimumFractionDigits: 0,
                }
            ).format(value);
        }

        function calculateTotal() {
            let quantity =
                parseInt(
                    quantityInput.value,
                    10
                );

            if (Number.isNaN(quantity)) {
                quantity = 0;
            }

            if (quantity < 0) {
                quantity = 0;
            }

            const total =
                quantity * unitPrice;

            totalPriceElement.textContent =
                formatRupiah(total);
        }

        quantityInput.addEventListener(
            "input",
            calculateTotal
        );

        calculateTotal();
    }


    /*
    |--------------------------------------------------------------------------
    | Continue To Payment
    |--------------------------------------------------------------------------
    */

    const continuePaymentButton =
        document.getElementById(
            "continue-payment"
        );

    if (
        continuePaymentButton &&
        paymentSection &&
        purchaseForm
    ) {
        continuePaymentButton.addEventListener(
            "click",
            () => {

                const buyerName =
                    document.getElementById(
                        "buyer_name"
                    );

                const phone =
                    document.getElementById(
                        "phone"
                    );

                const quantity =
                    document.getElementById(
                        "ticket_quantity"
                    );

                if (
                    !buyerName.value.trim()
                ) {
                    buyerName.focus();

                    alert(
                        "Nama pembeli wajib diisi."
                    );

                    return;
                }

                if (!phone.value.trim()) {
                    phone.focus();

                    alert(
                        "Nomor telepon wajib diisi."
                    );

                    return;
                }

                if (
                    !quantity.value ||
                    Number(quantity.value) < 1
                ) {
                    quantity.focus();

                    alert(
                        "Jumlah tiket minimal 1."
                    );

                    return;
                }

                paymentSection.classList.remove(
                    "hidden"
                );

                paymentSection.scrollIntoView({
                    behavior: "smooth",
                    block: "start",
                });
            }
        );
    }


    /*
    |--------------------------------------------------------------------------
    | Delete Confirmation
    |--------------------------------------------------------------------------
    */

    const deleteForms =
        document.querySelectorAll(
            ".delete-form"
        );

    deleteForms.forEach((form) => {
        form.addEventListener(
            "submit",
            (event) => {

                const confirmed =
                    window.confirm(
                        "Apakah Anda yakin ingin menghapus transaksi ini?"
                    );

                if (!confirmed) {
                    event.preventDefault();
                }
            }
        );
    });


    /*
    |--------------------------------------------------------------------------
    | Auto-hide Alert
    |--------------------------------------------------------------------------
    */

    const alerts =
        document.querySelectorAll(
            "[data-alert]"
        );

    alerts.forEach((alert) => {

        setTimeout(() => {

            alert.classList.add(
                "opacity-0"
            );

            setTimeout(() => {
                alert.remove();
            }, 300);

        }, 4000);
    });
});