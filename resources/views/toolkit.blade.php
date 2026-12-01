<x-app-layout
    title="KAYISE IT SMART Toolkit | Student Workbook"
    description="Download the KAYISE IT SMART Toolkit student workbook."
    keywords="KAYISE IT, SMART Toolkit, Student Workbook">

    <div class="bg-slate-50 min-h-screen">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 py-12">
            <div class="mb-8 text-center">
                <p class="text-sm font-semibold tracking-wide uppercase" style="color:#16A34A;">KAYISE IT</p>
                <h1 class="mt-3 text-3xl md:text-4xl font-bold text-slate-900">SMART Toolkit</h1>
                <p class="mt-3 text-slate-600">Student Workbook</p>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 md:p-8 text-center">
                @if ($toolkitReady)
                    <div class="mx-auto mb-6 flex h-16 w-16 items-center justify-center rounded-full" style="background-color: rgba(34, 197, 94, 0.12);">
                        <svg class="h-8 w-8" style="color:#16A34A;" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v12m0 0l-4-4m4 4l4-4M4 20h16"></path>
                        </svg>
                    </div>
                    <h2 class="text-xl font-bold text-slate-900">Your workbook is downloading</h2>
                    <p id="toolkit-status" class="mt-3 text-slate-600">
                        The download should start on its own. If it does not, use the button below.
                    </p>
                    <a id="toolkit-download"
                       href="{{ $downloadUrl }}"
                       download="{{ $toolkitFilename }}"
                       class="mt-8 inline-flex items-center justify-center rounded-full px-6 py-3 text-white font-semibold"
                       style="background:#16A34A;">
                        Download the workbook
                    </a>
                    <p class="mt-4 text-sm text-slate-500">{{ $toolkitFilename }}</p>

                    <iframe id="toolkit-download-frame" title="Workbook download" hidden src="about:blank"></iframe>
                    <script>
                        document.addEventListener('DOMContentLoaded', function () {
                            var frame = document.getElementById('toolkit-download-frame');
                            var link = document.getElementById('toolkit-download');
                            if (!frame || !link) {
                                return;
                            }
                            frame.src = link.href;
                        });
                    </script>
                @else
                    <h2 class="text-xl font-bold text-slate-900">Workbook coming soon</h2>
                    <p class="mt-3 text-slate-600">
                        The SMART Toolkit student workbook is not available for download yet. Please check back shortly.
                    </p>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
