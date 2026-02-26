<link href="https://cdn.tailwindcss.com?plugins=forms,container-queries" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet">

<div id="campus-chatbot" class="relative flex h-[600px] max-w-md mx-auto flex-col bg-background-light dark:bg-background-dark overflow-hidden rounded-xl shadow-lg">

  <!-- Header -->
  <div class="flex items-center p-4 border-b justify-between">
    <h2 class="font-bold text-lg">Campus Helper</h2>
    <button id="campus-chatbot-close" class="material-symbols-outlined">close</button>
  </div>

  <!-- Messages -->
  <div id="chat-messages" class="flex-1 overflow-y-auto p-4 space-y-6">
    <div class="flex gap-3">
      <div class="w-10 h-10 rounded-full bg-gray-300"></div>
      <div class="bg-gray-200 px-4 py-3 rounded-xl max-w-xs">
        Welcome to the AITD! How can I help you today?
      </div>
    </div>
  </div>

  <!-- Input -->
  <div class="flex items-center p-3 border-t gap-3">
    <input id="chat-input"
           class="flex-1 rounded-full px-4 py-2 bg-gray-200 focus:outline-none"
           placeholder="Ask a question..." />
    <button id="chat-send"
            class="bg-primary text-white rounded-full w-10 h-10 flex items-center justify-center">
      <span class="material-symbols-outlined">send</span>
    </button>
  </div>
</div>