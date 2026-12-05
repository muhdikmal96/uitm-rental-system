<!-- Deposit Payment Transfer Receipt Modal (Phase 2) -->
<div x-data="{
        open: false,
        actionUrl: '',
        depositAmount: '',
        bankName: '',
        bankAccount: '',
        bankHolder: '',
        duitnowQr: ''
    }"
    @open-deposit-modal.window="
        open = true;
        actionUrl = $event.detail.url;
        depositAmount = $event.detail.deposit;
        bankName = $event.detail.bank_name;
        bankAccount = $event.detail.bank_account;
        bankHolder = $event.detail.bank_holder;
        duitnowQr = $event.detail.duitnow_qr;
    "
    @keydown.escape.window="open = false"
    x-show="open" x-cloak style="display: none;"
    class="fixed inset-0 z-50 flex items-center justify-center bg-[#062C30]/65 backdrop-blur-sm p-3 sm:p-4 overflow-y-auto">
    <div @click.away="open = false"
        class="bg-white rounded-3xl max-w-lg w-full p-5 sm:p-6 shadow-2xl my-auto max-h-[92vh] flex flex-col border border-[var(--to-border)] space-y-4">

        <!-- Pinned Modal Header -->
        <div class="flex items-center justify-between border-b border-[var(--to-border)] pb-3.5 shrink-0">
            <div>
                <span class="inline-block text-[11px] font-bold text-[var(--to-deepest)] bg-[var(--to-ice)] px-2.5 py-0.5 rounded-full border border-[var(--to-border-strong)]">
                    Security Deposit Payment
                </span>
                <h3 class="text-base font-extrabold text-[var(--to-ink)] mt-1">
                    Transfer Deposit &amp; Upload Receipt
                </h3>
            </div>
            <button type="button" @click="open = false" aria-label="Close deposit modal"
                class="btn-clay-soft w-8 h-8 rounded-full flex items-center justify-center text-base font-bold cursor-pointer">
                &times;
            </button>
        </div>

        <!-- Scrollable Modal Content -->
        <div class="space-y-4 text-xs flex-1 overflow-y-auto pr-1 py-1">
            <!-- Deposit Amount Banner -->
            <div class="p-4 bg-[var(--to-ice)]/75 rounded-2xl border border-[var(--to-border-strong)] flex items-center justify-between gap-3">
                <div>
                    <span class="text-[11px] text-[var(--to-deep)] font-bold block">Amount Payable</span>
                    <span class="text-xs text-[var(--to-ink-secondary)]">1-Month Security Deposit &amp; Utility</span>
                </div>
                <div class="text-right shrink-0">
                    <strong class="text-2xl font-extrabold text-[var(--to-deepest)] tabular-nums" x-text="'RM ' + depositAmount"></strong>
                </div>
            </div>

            <!-- Landlord Bank Account & QR Card (Recessed Skeuo Well) -->
            <div class="skeuo-well p-4 rounded-2xl space-y-3">
                <span class="text-xs font-bold text-[var(--to-ink-secondary)] block">Landlord Receiving Account</span>

                <div class="grid grid-cols-2 gap-3 text-xs">
                    <div>
                        <span class="text-[11px] text-[var(--to-ink-muted)] block font-medium">Bank</span>
                        <strong class="text-[var(--to-ink)]" x-text="bankName"></strong>
                    </div>
                    <div>
                        <span class="text-[11px] text-[var(--to-ink-muted)] block font-medium">Account Holder</span>
                        <strong class="text-[var(--to-ink)]" x-text="bankHolder"></strong>
                    </div>
                    <div class="col-span-2 bg-white p-3 rounded-xl border border-[var(--to-border)] flex items-center justify-between gap-2 shadow-2xs">
                        <div class="min-w-0">
                            <span class="text-[11px] text-[var(--to-ink-muted)] block font-medium">Account Number</span>
                            <span class="text-sm font-mono font-bold text-[var(--to-deepest)] tabular-nums" x-text="bankAccount"></span>
                        </div>
                        <button type="button"
                            @click="navigator.clipboard.writeText(bankAccount); window.showToast('Account number copied to clipboard.', 'success');"
                            class="btn-clay-soft px-3 py-1.5 text-[11px] font-bold rounded-lg cursor-pointer shrink-0">
                            Copy
                        </button>
                    </div>
                </div>

                <!-- DuitNow QR Preview -->
                <template x-if="duitnowQr">
                    <div class="pt-3 border-t border-[var(--to-border)] text-center space-y-2.5">
                        <div class="inline-flex items-center gap-1.5 px-3 py-1 bg-white text-[var(--to-deepest)] rounded-full text-[11px] font-bold border border-[var(--to-border-strong)]">
                            <svg class="w-3.5 h-3.5 text-[var(--to-primary)]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z" />
                            </svg>
                            <span>Instant QR Pay (DuitNow)</span>
                        </div>

                        <div class="w-52 h-52 sm:w-56 sm:h-56 mx-auto bg-white p-2.5 rounded-2xl border-2 border-[var(--to-border-strong)] shadow-sm flex items-center justify-center overflow-hidden">
                            <img :src="duitnowQr" alt="DuitNow QR Code" class="w-full h-full object-contain rounded-xl">
                        </div>

                        <p class="text-[11px] text-[var(--to-ink-muted)] font-medium">
                            Scan with Maybank MAE, CIMB OCTO, Touch &apos;n Go eWallet, or any Malaysian banking app.
                        </p>
                    </div>
                </template>
            </div>

            <!-- Receipt Upload Form -->
            <form :action="actionUrl" method="POST" enctype="multipart/form-data" class="space-y-4 pt-1">
                @csrf

                <div>
                    <label class="block text-xs font-bold text-[var(--to-ink)] mb-1.5">
                        Upload Bank Transfer Receipt Slip <span class="text-rose-600">*</span>
                    </label>
                    <input type="file" name="deposit_receipt" accept=".pdf,.jpg,.jpeg,.png" required
                        class="skeuo-well w-full text-xs text-[var(--to-ink-secondary)] file:mr-3 file:py-2 file:px-3.5 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-[var(--to-deep)] file:text-white hover:file:bg-[var(--to-deepest)] rounded-xl cursor-pointer">
                    <p class="text-[11px] text-[var(--to-ink-muted)] mt-1.5">
                        Accepts PDF, JPG, PNG (Max: 5MB). Ensure transaction reference and amount are clearly legible.
                    </p>
                </div>

                <div class="flex items-center justify-end gap-2.5 pt-3 border-t border-[var(--to-border)] shrink-0">
                    <button type="button" @click="open = false"
                        class="btn-clay-soft px-4 py-2 font-bold text-xs rounded-xl cursor-pointer">
                        Cancel
                    </button>
                    <button type="submit"
                        class="btn-clay-primary px-5 py-2.5 font-bold text-xs rounded-xl flex items-center gap-1.5 cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                        </svg>
                        <span>Upload &amp; Notify Landlord</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
