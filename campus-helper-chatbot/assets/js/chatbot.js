jQuery(document).ready(function ($) {
  // Toggle chatbot visibility
  $("#campus-chatbot-button").on("click", function () {
    $("#campus-chatbot").toggleClass("open");
  });

  // Close chatbot when close button is clicked
  $("#campus-chatbot-close").on("click", function () {
    $("#campus-chatbot").removeClass("open");
  });

  $("#chat-send").on("click", sendMessage);
  $("#chat-input").on("keypress", function (e) {
    if (e.which === 13) sendMessage();
  });

  function sendMessage() {
    const input = $("#chat-input");
    const message = input.val().trim();
    if (!message) return;

    appendUserMessage(message);
    input.val("");

    showTyping();

    // Simulated response (replace with real API)
    setTimeout(() => {
      removeTyping();
      appendBotMessage("John works in the Computer Science department.");
    }, 1200);
  }

  function appendUserMessage(text) {
    $("#chat-messages").append(`
      <div class="flex gap-3 justify-end">
        <div class="bg-primary text-white px-4 py-3 rounded-xl max-w-xs">
          ${text}
        </div>
      </div>
    `);
    scrollBottom();
  }

  function appendBotMessage(text) {
    $("#chat-messages").append(`
      <div class="flex gap-3">
        <div class="w-10 h-10 rounded-full bg-gray-300"></div>
        <div class="bg-gray-200 px-4 py-3 rounded-xl max-w-xs">
          ${text}
        </div>
      </div>
    `);
    scrollBottom();
  }

  function showTyping() {
    $("#chat-messages").append(`
      <div id="typing" class="text-gray-500 text-sm">Typing...</div>
    `);
    scrollBottom();
  }

  function removeTyping() {
    $("#typing").remove();
  }

  function scrollBottom() {
    const container = $("#chat-messages");
    container.scrollTop(container[0].scrollHeight);
  }
});
