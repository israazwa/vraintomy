<section>
    <div class="max-w-screen-xl mx-auto mt-5 bg-gray-700 rounded-lg text-gray-100 p-1">
      <h2 class="text-xl md:text-2xl font-extrabold text-center 
           text-white tracking-wide drop-shadow-md">
            CHATBOT VRAINTOMY
        </h2>
        <p class="text-base md:text-lg font-medium text-center text-gray-400 
                tracking-wide">
            Ayo! Tanyakan seputar materi Vraintomy
        </p>

        <div id="chatbox" 
            class="space-y-2 h-96 overflow-y-auto mb-4 bg-gray-800 p-4 rounded transition-all duration-300 ease-in-out">
            <div class="p-2 rounded-lg max-w-[75%] mr-auto bg-orange-800 text-gray-100 text-left">
                    Halo! Saya Chatbot Vraintomy. Ada yang bisa saya bantu?
            </div>
            @foreach($chat as $entry)
                <div class="p-2 rounded-lg max-w-[75%] ml-auto bg-pink-800 text-white text-right">
                    <p>{{ $entry['user'] }}</p>
                </div>
                <div class="p-2 rounded-lg max-w-[75%] mr-auto bg-orange-800 text-gray-100 text-left">
                    <p>{{ $entry['bot'] }}</p>
                    <span class="font-extralight text-sm bg-black/20 p-1 px-2 rounded-sm mt-1" style="user-select: none;" >Periksa jawaban dari Ai dengan seksama sebelum Anda membagikan kepada yang lain!</span>
                </div>
            @endforeach

            <div wire:loading class="flex justify-center">
                <div class="flex space-x-2">
                    <div class="w-2 h-2 bg-red-400 rounded-full animate-bounce"></div>
                    <div class="w-2 h-2 bg-pink-500 rounded-full animate-bounce delay-150"></div>
                    <div class="w-2 h-2 bg-orange-600 rounded-full animate-bounce delay-300"></div>
                </div>
            </div>
        </div>

        <form wire:submit="send" class="flex gap-2" id="chat-form">
            <input type="text" wire:model="message" id="message-input"
                class="flex-1 border border-gray-500 rounded px-3 py-2 bg-gray-800 text-gray-100 focus:outline-none focus:ring-2 focus:ring-blue-400 transition duration-300 ease-in-out"
                placeholder="Tulis pesan..." required>
            <button type="submit"
                    class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700 transition duration-300 ease-in-out">
                Kirim
            </button>
        </form>
    </div>
    <script>
    document.addEventListener("DOMContentLoaded", function () {
        const form = document.getElementById("chat-form");
        const input = document.getElementById("message-input");

        form.addEventListener("submit", function (e) {
            e.preventDefault(); 

            const message = input.value.trim();
            if (message !== "") {
                console.log("Pesan dikirim:", message);
                input.value = "";
            }
        });
    });
    </script>


    <script>
        document.addEventListener("livewire:update", () => {
            const chatbox = document.getElementById("chatbox");
            if (chatbox) {
                chatbox.scrollTo({
                    top: chatbox.scrollHeight,
                    behavior: "smooth"  
                });
            }
        });
    </script>

</section>