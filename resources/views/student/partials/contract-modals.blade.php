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
    class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm p-3 sm:p-4 overflow-y-auto">
    <div @click.away="open = false"
        class="bg-white rounded-3xl max-w-lg w-full p-5 sm:p-6 shadow-2xl my-auto max-h-[92vh] flex flex-col border border-slate-100 space-y-4">
        
        <!-- Pinned Modal Header -->
        <div class="flex items-center justify-between border-b border-slate-100 pb-3 flex-shrink-0">
            <div>
                <span class="text-[10px] font-bold uppercase text-emerald-700 bg-emerald-50 px-2.5 py-0.5 rounded-full border border-emerald-200">
                    Security Deposit Payment
                </span>
                <h3 class="text-base font-black text-slate-900 mt-1">
                    Transfer Deposit & Upload Receipt
                </h3>
            </div>
            <button type="button" @click="open = false"
                class="w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-500 hover:text-slate-800 flex items-center justify-center text-lg font-bold transition cursor-pointer">
                &times;
            </button>
        </div>

        <!-- Scrollable Modal Content (Will Never Cut Off at Top) -->
        <div class="space-y-4 text-xs flex-1 overflow-y-auto pr-1 py-1">
            <!-- Deposit Amount Banner -->
            <div class="p-4 bg-emerald-50 rounded-2xl border border-emerald-200 flex items-center justify-between">
                <div>
                    <span class="text-[10px] text-emerald-800 font-bold uppercase tracking-wider block">Amount Payable</span>
                    <span class="text-xs text-slate-600">1-Month Security Deposit & Utility</span>
                </div>
                <div class="text-right">
                    <strong class="text-2xl font-black text-emerald-700" x-text="'RM ' + depositAmount"></strong>
                </div>
            </div>

            <!-- Landlord Bank Account & QR Card -->
            <div class="p-4 bg-slate-50 rounded-2xl border border-slate-200 space-y-3">
                <span class="text-[10px] font-bold text-slate-500 uppercase tracking-wide block">Landlord Receiving Account</span>
                
                <div class="grid grid-cols-2 gap-3 text-xs">
                    <div>
                        <span class="text-[10px] text-slate-400 block font-medium">Bank</span>
                        <strong class="text-slate-800" x-text="bankName"></strong>
                    </div>
                    <div>
                        <span class="text-[10px] text-slate-400 block font-medium">Account Holder</span>
                        <strong class="text-slate-800" x-text="bankHolder"></strong>
                    </div>
                    <div class="col-span-2 bg-white p-3 rounded-xl border border-slate-200 flex items-center justify-between shadow-2xs">
                        <div>
                            <span class="text-[10px] text-slate-400 block font-medium">Account Number</span>
                            <span class="text-sm font-mono font-bold text-[#3b0764]" x-text="bankAccount"></span>
                        </div>
                        <button type="button"
                            @click="navigator.clipboard.writeText(bankAccount); alert('Account number copied to clipboard!');"
                            class="px-2.5 py-1 text-[10px] font-bold text-purple-700 bg-purple-50 hover:bg-purple-100 rounded-lg transition cursor-pointer">
                            Copy
                        </button>
                    </div>
                </div>

                <!-- DuitNow QR Preview (Auto-Cropped Square Box) -->
                <template x-if="duitnowQr">
                    <div class="pt-3 border-t border-slate-200 text-center space-y-2">
                        <div class="inline-flex items-center gap-1.5 px-3 py-1 bg-purple-50 text-[#3b0764] rounded-full text-[10px] font-bold uppercase tracking-wider border border-purple-200">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z" />
                            </svg>
                            <span>Instant QR Pay (DuitNow)</span>
                        </div>

                        <!-- Fixed-size Elegant Square Card (No more gigantic/tall overflow) -->
                        <div class="w-52 h-52 sm:w-56 sm:h-56 mx-auto bg-white p-2.5 rounded-2xl border-2 border-purple-200 shadow-sm flex items-center justify-center overflow-hidden">
                            <img :src="duitnowQr" alt="DuitNow QR Code" class="w-full h-full object-contain rounded-xl">
                        </div>

                        <p class="text-[10px] text-slate-500 font-medium">
                            Scan with Maybank MAE, CIMB OCTO, Touch 'n Go eWallet, or any Malaysian banking app.
                        </p>
                    </div>
                </template>
            </div>

            <!-- Receipt Upload Form -->
            <form :action="actionUrl" method="POST" enctype="multipart/form-data" class="space-y-4 pt-1">
                @csrf

                <div>
                    <label class="block text-xs font-black text-slate-700 uppercase mb-1">
                        Upload Bank Transfer Receipt Slip <span class="text-rose-500">*</span>
                    </label>
                    <input type="file" name="deposit_receipt" accept=".pdf,.jpg,.jpeg,.png" required
                        class="w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-emerald-50 file:text-emerald-800 hover:file:bg-emerald-100 border border-slate-300 rounded-xl cursor-pointer">
                    <p class="text-[10px] text-slate-500 mt-1">
                        Accepts PDF, JPG, PNG (Max: 5MB). Ensure transaction reference and amount are clearly legible.
                    </p>
                </div>

                <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100 flex-shrink-0">
                    <button type="button" @click="open = false"
                        class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs rounded-xl transition cursor-pointer">
                        Cancel
                    </button>
                    <button type="submit"
                        class="px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs rounded-xl shadow transition flex items-center gap-1.5 cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                        </svg>
                        <span>Upload & Notify Landlord</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
