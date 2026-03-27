<!-- Admin Reset Link Page -->
<div class="flex items-center gap-3 mb-6">
    <a href="<?= BASE_URL ?>/users/index" class="text-gray-400 hover:text-gray-600">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
        </svg>
    </a>
    <h2 class="text-xl font-bold text-gray-800">Password Reset Link</h2>
</div>

<div class="max-w-lg">
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">

        <!-- Success header -->
        <div class="flex items-center gap-3 mb-5 pb-5 border-b border-gray-100">
            <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center flex-shrink-0">
                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <div>
                <p class="font-semibold text-gray-800">Link generated for <span class="text-blue-600"><?= htmlspecialchars($resetName) ?></span></p>
                <p class="text-xs text-gray-400 mt-0.5">Expires in 2 hours · Single use only</p>
            </div>
        </div>

        <!-- Warning -->
        <div class="bg-amber-50 border border-amber-200 rounded-xl p-4 mb-5 flex gap-3">
            <svg class="w-5 h-5 text-amber-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
            </svg>
            <div class="text-sm text-amber-800">
                <p class="font-semibold mb-0.5">Share this link securely</p>
                <p class="text-xs text-amber-700">Send it via WhatsApp or hand it to the user directly. Do not share via email or post it publicly. This page will not show the link again after you leave.</p>
            </div>
        </div>

        <!-- Link box -->
        <label class="block text-sm font-medium text-gray-700 mb-2">Reset Link</label>
        <div class="flex gap-2 mb-2">
            <input type="text" id="resetUrl"
                   value="<?= htmlspecialchars($resetUrl) ?>"
                   readonly
                   class="flex-1 px-3 py-2.5 border border-gray-200 rounded-lg text-xs text-gray-600 bg-gray-50 font-mono select-all">
            <button onclick="copyLink()" id="copyBtn"
                    class="px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg flex-shrink-0 transition-colors">
                Copy
            </button>
        </div>
        <p class="text-xs text-gray-400 mb-6">Click the link field to select all, then copy — or use the Copy button.</p>

        <!-- Actions -->
        <div class="flex gap-3">
            <a href="<?= BASE_URL ?>/users/index"
               class="flex-1 text-center border border-gray-300 hover:bg-gray-50 text-gray-700 font-medium px-4 py-2.5 rounded-lg text-sm transition-colors">
                Back to Users
            </a>
        </div>
    </div>
</div>

<script>
function copyLink() {
    const input = document.getElementById('resetUrl');
    input.select();
    navigator.clipboard.writeText(input.value).then(() => {
        const btn = document.getElementById('copyBtn');
        btn.textContent = '✓ Copied!';
        btn.classList.replace('bg-blue-600','bg-green-600');
        setTimeout(() => {
            btn.textContent = 'Copy';
            btn.classList.replace('bg-green-600','bg-blue-600');
        }, 3000);
    });
}
// Auto-select on click
document.getElementById('resetUrl').addEventListener('click', function() { this.select(); });
</script>
