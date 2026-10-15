<x-guest-layout>
    <div class="flex flex-col h-full animate-fade-in-up">
        <div class="flex items-center justify-between mb-8">
            <div class="flex items-center space-x-3">
                <div class="p-2 bg-brand text-white rounded-xl shadow-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1V8h-1m1-4H8a2 2 0 00-2 2v14a2 2 0 002-2h8a2 2 0 002-2V8a2 2 0 00-2-2h-1m-6 4h4" />
                    </svg>
                </div>
                <h1 class="text-2xl font-bold text-gray-900 tracking-tight">Instructions</h1>
            </div>
            <a href="{{ route('login') }}" class="text-gray-400 hover:text-gray-600 transition-colors p-1">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </a>
        </div>

        <div class="space-y-6 text-gray-700 leading-relaxed text-sm sm:text-base">
            <p class="text-gray-600">
                For password reset requests and other reports for both GC Systems and Google Workspace account, kindly send an email to
                <a href="mailto:webadmin@gordoncollege.edu.ph" class="text-brand font-bold hover:underline decoration-2 underline-offset-2">webadmin@gordoncollege.edu.ph</a>
                using your domain email account or your registered alternate email account (personal) with the following format:
            </p>

            <div class="relative overflow-hidden rounded-2xl border border-gray-100 bg-gray-50 p-6 shadow-sm">
                {{-- Design accent --}}
                <div class="absolute inset-y-0 left-0 w-1 bg-brand"></div>

                <dl class="space-y-4 font-mono text-xs text-gray-800 sm:text-sm">
                    <div class="sm:grid sm:grid-cols-[10rem_1fr] sm:gap-x-4">
                        <dt class="font-semibold text-gray-500">Subject:</dt>
                        <dd class="mt-1 text-gray-900 sm:mt-0">Password RESET Request for [GCES/GCLAMP/Google Account] (or the issue that you want to resolve)</dd>
                    </div>
                    <div class="sm:grid sm:grid-cols-[10rem_1fr] sm:gap-x-4">
                        <dt class="font-semibold text-gray-500">Student Number:</dt>
                        <dd class="mt-1 text-gray-900 sm:mt-0">[your student number]</dd>
                    </div>
                    <div class="sm:grid sm:grid-cols-[10rem_1fr] sm:gap-x-4">
                        <dt class="font-semibold text-gray-500">Student's Name (LN, FN MI):</dt>
                        <dd class="mt-1 text-gray-900 sm:mt-0">[lastname, firstname, middle initial]</dd>
                    </div>
                    <div class="sm:grid sm:grid-cols-[10rem_1fr] sm:gap-x-4">
                        <dt class="font-semibold text-gray-500">Reason:</dt>
                        <dd class="mt-1 text-gray-900 sm:mt-0">[state your reason here]</dd>
                    </div>
                    <div class="sm:grid sm:grid-cols-[10rem_1fr] sm:gap-x-4">
                        <dt class="font-semibold text-gray-500">Note:</dt>
                        <dd class="mt-1 text-gray-900 sm:mt-0">Attach a clear and verifiable screenshot/s of the reported issue.</dd>
                    </div>
                </dl>
            </div>

            <p class="text-gray-600">
                Once verified, you will receive an email that contains the new account credentials. Only those emails that used the GC domain account or the registered alternate email account (personal email account that you registered using GCES) will be processed online. Otherwise, proceed to the MIS office (3rd floor, Rm. 302) to process your request.
            </p>
        </div>
    </div>
</x-guest-layout>
