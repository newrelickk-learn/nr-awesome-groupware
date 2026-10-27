@auth
<div x-data="{ count: 0 }"
     x-init="
        fetch('/notifications/unread-count').then(r => r.json()).then(d => count = d.count);
        setInterval(() => fetch('/notifications/unread-count').then(r => r.json()).then(d => count = d.count), 5000)
     ">
    <a href="/notifications" class="relative inline-flex items-center text-gray-600 hover:text-gray-900">
        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
        </svg>
        <span x-show="count > 0"
              x-text="count"
              class="absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full h-4 w-4 flex items-center justify-center leading-none">
        </span>
    </a>
</div>
@endauth
