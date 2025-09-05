<!-- Modal Start -->
@foreach ($farhan_data as $farhan_data)
<div class="modal fade" id="farhanadmin_chatting{{$farhan_data->id_pengaduan}}" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel{{$farhan_data->id_pengaduan}}" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content chat-modal">
            <div class="modal-header chat-header">
                <h1 class="modal-title fs-5" id="staticBackdropLabel{{$farhan_data->id_pengaduan}}"><i class='bx bx-user-circle'></i></h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body chat-body">
                <!-- Menampilkan Pesan Sebelumnya (Tanggapan) -->
                @foreach ($farhan_data->tg as $tanggapan)
                    <div class="chat-message left">
                        <strong>Petugas (ID: {{ $tanggapan->id_petugas }}):</strong> {{ $tanggapan->tanggapan }}
                    </div>
                @endforeach
            </div>
            <div class="modal-footer chat-footer">
                <!-- Form untuk mengirim tanggapan -->
                <form action="/tanggapan/{{$farhan_data->id_pengaduan}}" method="POST">
                    @csrf
                    <!-- Menambahkan hidden input untuk id_petugas yang diambil dari session -->
                    <input type="hidden" name="id_petugas" value="{{ Auth::guard('petugas')->user()->id_petugas }}">
                    <input type="text" class="form-control chat-input" placeholder="Type your message..." rows="3" name="farhan_tanggapan" required>
                    <button type="submit" class="btn btn-send-chat">Send</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endforeach
<!-- Modal End -->


<style>
    /* Modal Background */
    .chat-modal {
        background-color: #e8f7ff; /* Soft Light Blue Pastel Background */
        border-radius: 15px;
    }

    /* Modal Header */
    .chat-header {
        background-color: #4bce61; /* Light Blue for header */
        border-radius: 15px 15px 0 0;
        padding: 15px;
        text-align: center;
        color: #001c38; /* Darker Text for contrast */
    }

    /* Modal Body */
    .chat-body {
        background-color: #f3faff; /* Lighter Blue Pastel for body */
        padding: 20px;
        border-radius: 0 0 15px 15px;
        max-height: 300px;
        overflow-y: auto;
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    /* Chat Messages */
    .chat-message {
        padding: 12px;
        border-radius: 15px;
        max-width: 70%;
        font-size: 14px;
        color: #333; /* Darker text for better readability */
        word-wrap: break-word; /* Allow long words to break and wrap */
        margin-bottom: 10px;
    }

    /* Pesan dari Aplikasi (kiri) */
    .chat-message.left {
        background-color: #c5e1e1; /* Light Green for chat bubble */
        margin-left: 0;
        margin-right: auto;
    }

    /* Pesan dari Pengguna (kanan) */
    .chat-message.right {
        background-color: #a4e3b2; /* Light Pastel Green for user messages */
        margin-left: auto;
        margin-right: 0;
    }

    /* Chat Input Area */
    .chat-input-container {
        margin-top: 20px;
        display: flex;
        justify-content: center;
    }

    .chat-input {
        border-radius: 20px;
        border: 1px solid #b3e5fc; /* Light Blue border */
        padding: 10px;
        font-size: 14px;
        background-color: #ffffff; /* White background for input */
        resize: none;
        width: 80%; /* Make the input text area take most of the width */
    }

    /* Modal Footer */
    .chat-footer {
        text-align: center;
        padding: 10px;
    }

    .btn-close-chat {
        background-color: #ff6f61; /* Red-Orange for Close Button */
        color: white;
        border-radius: 25px;
    }

    .btn-send-chat {
        background-color: #81c784; /* Soft Pastel Green for Send Button */
        color: white;
        border-radius: 25px;
    }
    </style>
