<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <p class="text-xs font-extrabold uppercase tracking-[0.24em] text-[var(--terra)]">Messaging</p>
                <h2 class="mt-1 text-2xl font-semibold text-[var(--navy)]">Chat dengan {{ $targetUser->name }}</h2>
                <p class="mt-1 text-sm text-[var(--muted)]">Realtime chat berbasis Laravel Echo dan Pusher.</p>
            </div>
            <span class="badge badge-green">Online</span>
        </div>
    </x-slot>

    <div class="py-10">
        <div
            id="chat-app"
            class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8"
            data-current-user-id="{{ auth()->id() }}"
            data-channel-name="{{ $channelName }}"
            data-store-url="{{ route('chats.store') }}"
        >
            <div class="surface-card overflow-hidden">
                <div class="border-b border-[var(--border)] bg-[var(--navy)] px-5 py-4 text-white sm:px-6">
                    <p class="text-xs font-extrabold uppercase tracking-[0.24em] text-white/70">Conversation</p>
                    <h3 class="mt-1 text-lg font-semibold">Pesan realtime tersinkron otomatis.</h3>
                </div>

                <div id="chat-messages" class="max-h-[520px] space-y-3 overflow-y-auto bg-[var(--cream)] p-4 sm:p-6">
                    @foreach ($messages as $message)
                        <div class="rounded-xl p-3 shadow-sm {{ $message->sender_id === auth()->id() ? 'bg-[rgba(196,97,74,0.1)] text-[var(--navy)]' : 'bg-white text-[var(--navy)]' }}">
                            <p class="text-xs font-semibold text-[var(--terra)]">{{ $message->sender->name }}</p>
                            <p class="mt-1 text-sm leading-6">{{ $message->message }}</p>
                        </div>
                    @endforeach
                </div>

                <form id="chat-form" class="flex gap-2 border-t border-[var(--border)] bg-white p-4 sm:p-5">
                    @csrf
                    <input type="hidden" id="receiver_id" name="receiver_id" value="{{ $targetUser->id }}">
                    <input id="message" name="message" class="w-full rounded-xl border-[var(--border)] bg-[var(--cream)] text-[var(--navy)]" placeholder="Tulis pesan..." required>
                    <button class="rounded-xl bg-[var(--terra)] px-4 py-2 font-semibold text-white transition hover:brightness-95" type="submit">Kirim</button>
                </form>
            </div>
        </div>
    </div>

    <script>
        const chatApp = document.getElementById('chat-app');
        const chatMessages = document.getElementById('chat-messages');
        const form = document.getElementById('chat-form');
        const messageInput = document.getElementById('message');
        const receiverId = document.getElementById('receiver_id').value;
        const currentUserId = Number(chatApp.dataset.currentUserId);
        const channelName = chatApp.dataset.channelName;
        const storeUrl = chatApp.dataset.storeUrl;

        const appendMessage = (payload) => {
            const isMine = Number(payload.sender_id) === Number(currentUserId);
            const wrapper = document.createElement('div');
            wrapper.className = 'rounded-xl p-3 shadow-sm ' + (isMine ? 'bg-[rgba(196,97,74,0.1)] text-[var(--navy)]' : 'bg-white text-[var(--navy)]');
            wrapper.innerHTML = `<p class="text-xs font-semibold text-[var(--terra)]">${payload.sender_name ?? 'User'}</p><p class="mt-1 text-sm leading-6">${payload.message}</p>`;
            chatMessages.appendChild(wrapper);
            chatMessages.scrollTop = chatMessages.scrollHeight;
        };

        form.addEventListener('submit', async (event) => {
            event.preventDefault();

            const message = messageInput.value.trim();
            if (!message) {
                return;
            }

            const response = await fetch(storeUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
                },
                body: JSON.stringify({
                    receiver_id: receiverId,
                    message,
                }),
            });

            if (!response.ok) {
                return;
            }

            const data = await response.json();
            appendMessage({
                ...data.message,
                sender_name: 'Saya',
            });
            messageInput.value = '';
        });

        window.Echo.private(channelName)
            .listen('.chat.message.sent', (event) => {
                if (Number(event.sender_id) === Number(currentUserId)) {
                    return;
                }

                appendMessage(event);
            });

        chatMessages.scrollTop = chatMessages.scrollHeight;
    </script>
</x-app-layout>
