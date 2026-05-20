<?php require_once __DIR__ . '/../../views/client_header.php'; ?>
<h1 class="text-3xl font-sans font-bold text-white mb-8">Invoices & Payments</h1>
<div class="bg-black/40 border border-white/10 rounded-xl overflow-hidden">
    <table class="w-full text-left">
        <thead class="bg-black/60 border-b border-white/10">
            <tr>
                <th class="p-4 text-sm font-medium text-gray-400">Invoice ID</th>
                <th class="p-4 text-sm font-medium text-gray-400">Event</th>
                <th class="p-4 text-sm font-medium text-gray-400">Amount</th>
                <th class="p-4 text-sm font-medium text-gray-400">Status</th>
                <th class="p-4 text-sm font-medium text-gray-400">Action</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-white/10 text-gray-300">
            <!-- Placeholder Row -->
            <tr class="hover:bg-white/5 transition">
                <td class="p-4 font-mono text-sm">#INV-2024-001</td>
                <td class="p-4">Corporate Annual Day</td>
                <td class="p-4">₹1,50,000</td>
                <td class="p-4"><span class="px-2 py-1 bg-yellow-500/20 text-yellow-500 rounded text-xs font-semibold">Pending</span></td>
                <td class="p-4">
                    <button class="pay-btn btn-gold text-xs px-4 py-1" data-invoice-id="INV-2024-001" data-amount="150000">Pay Now</button>
                    <a href="#" class="text-xs text-gray-400 hover:text-white ml-3">Download PDF</a>
                </td>
            </tr>
        </tbody>
    </table>
</div>

<script>
    // Plugin-ready Razorpay initialization stub
    document.addEventListener('DOMContentLoaded', function() {
        const payButtons = document.querySelectorAll('.pay-btn');

        payButtons.forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                const invoiceId = this.dataset.invoiceId;
                const amount = this.dataset.amount;

                console.log(`Initiating payment for ${invoiceId} - Amount: ${amount}`);

                // Uncomment and implement when Razorpay SDK is loaded:
                /*
                if (typeof Razorpay !== 'undefined') {
                    const options = {
                        "key": "YOUR_RAZORPAY_KEY", // Enter the Key ID generated from the Dashboard
                        "amount": amount * 100, // Amount is in currency subunits (paise)
                        "currency": "INR",
                        "name": "PHILIA EVENTS",
                        "description": `Payment for Invoice ${invoiceId}`,
                        "image": "/assets/images/ui/logo.png",
                        "handler": function (response){
                            // Handle successful payment
                            console.log(response.razorpay_payment_id);
                            // Send payment ID and invoice ID to your server for verification
                        },
                        "prefill": {
                            "name": "Client Name",
                            "email": "client@example.com",
                            "contact": "9999999999"
                        },
                        "theme": {
                            "color": "#D4AF37"
                        }
                    };
                    const rzp = new Razorpay(options);
                    rzp.on('payment.failed', function (response){
                        console.error(response.error.description);
                    });
                    rzp.open();
                } else {
                    alert("Payment gateway is currently in test mode.");
                }
                */
               alert("Payment gateway integration ready. SDK required.");
            });
        });
    });
</script>
        </main>
    </div>
</body>
</html>
