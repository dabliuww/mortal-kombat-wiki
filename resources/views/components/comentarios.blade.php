
@php
    $comentarios = $item->comentarios()
        ->with('user')
        ->latest()
        ->get();
@endphp

<section class="comments-section">

    <div class="comments-heading">
        <span class="section-line"></span>
        <h2>COMENTÁRIOS</h2>
        <span class="comments-count">{{ $comentarios->count() }}</span>
    </div>

    @if(session('success'))
        <div class="comment-success">
            {{ session('success') }}
        </div>
    @endif

    @auth
        <form
            action="{{ route('comentarios.store', ['tipo' => $tipo, 'id' => $item->id]) }}"
            method="POST"
            class="comment-form"
        >
            @csrf

            <div class="comment-user">
                <div class="comment-avatar">
                    <span class="avatar-initials">
    {{ auth()->user()->initials() }}
</span>

@if (auth()->user()->avatar)
    <img
        src="{{ asset('storage/' . auth()->user()->avatar) }}"
        class="comment-avatar-image"
        alt=""
        onerror="this.remove()">
@endif
                </div>

                <div>
                    <strong>{{ auth()->user()->name }}</strong>
                    <span>Deixe sua opinião sobre este conteúdo</span>
                </div>
            </div>

            <textarea
                name="conteudo"
                placeholder="Escreva seu comentário..."
                maxlength="2000"
                required
            >{{ old('conteudo') }}</textarea>

            @error('conteudo')
                <p class="comment-error">{{ $message }}</p>
            @enderror

            <button type="submit" class="comment-submit">
                PUBLICAR COMENTÁRIO
            </button>
        </form>
    @else
        <div class="comment-login">
            <p>Entre na sua conta para participar da discussão.</p>
            <a href="{{ route('login') }}">FAZER LOGIN</a>
        </div>
    @endauth

    <div class="comments-list">

        @forelse($comentarios as $comentario)

            <article class="comment-card">

                <div class="comment-top">

                    <div class="comment-author">
                        <div class="comment-avatar">
                            <span class="avatar-initials">
    {{ $comentario->user->initials() }}
</span>

@if ($comentario->user->avatar)
    <img
        src="{{ asset('storage/' . $comentario->user->avatar) }}"
        class="comment-avatar-image"
        alt=""
        onerror="this.remove()">
@endif
                        </div>

                        <div>
                            <strong>{{ $comentario->user->name }}</strong>
                            <span>
                                {{ $comentario->created_at->format('d/m/Y \à\s H:i') }}
                            </span>
                        </div>
                    </div>

                    @auth
                        @if(auth()->id() === $comentario->user_id || auth()->user()->isAdmin())

                            <div class="comment-actions">

                                <button
                                    type="button"
                                    onclick="editarComentario({{ $comentario->id }})"
                                >
                                    EDITAR
                                </button>

                                <form
                                    action="{{ route('comentarios.destroy', $comentario->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Deseja realmente excluir este comentário?')"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit">EXCLUIR</button>
                                </form>

                            </div>

                        @endif
                    @endauth

                </div>

                <p class="comment-content" id="conteudo-{{ $comentario->id }}">
                    {{ $comentario->conteudo }}
                </p>

                @auth
                    @if(auth()->id() === $comentario->user_id || auth()->user()->isAdmin())

                        <form
                            action="{{ route('comentarios.update', $comentario->id) }}"
                            method="POST"
                            class="comment-edit-form"
                            id="editar-{{ $comentario->id }}"
                            style="display: none;"
                        >
                            @csrf
                            @method('PUT')

                            <textarea name="conteudo" maxlength="2000" required>{{ $comentario->conteudo }}</textarea>

                            <div class="comment-edit-actions">
                                <button type="submit">SALVAR</button>
                                <button type="button" onclick="cancelarEdicao({{ $comentario->id }})">
                                    CANCELAR
                                </button>
                            </div>
                        </form>

                    @endif
                @endauth

            </article>

        @empty

            <div class="comments-empty">
                <span>✦</span>
                <p>NENHUM COMENTÁRIO AINDA</p>
                <small>Seja o primeiro a compartilhar sua opinião.</small>
            </div>

        @endforelse

    </div>

</section>

<style>
    .comments-section {
        width: 100%;
        margin: 80px auto 40px;
        color: #e8e3df;
    }

    .comments-heading {
        display: flex;
        align-items: center;
        gap: 16px;
        margin-bottom: 35px;
    }

    .section-line {
        width: 5px;
        height: 30px;
        background: #b8323b;
    }

    .comments-heading h2 {
        font-size: 25px;
        letter-spacing: 3px;
    }

    .comments-count {
        background: #28191d;
        color: #e14b55;
        padding: 6px 12px;
        border-radius: 4px;
        font-size: 13px;
    }

    .comment-form,
    .comment-card {
        background: #141416;
        border: 1px solid #302326;
        padding: 25px;
        margin-bottom: 20px;
    }

    .comment-user,
    .comment-author,
    .comment-top {
        display: flex;
        align-items: center;
    }

    .comment-user,
    .comment-author {
        gap: 13px;
    }

    .comment-top {
        justify-content: space-between;
        gap: 15px;
        flex-wrap: wrap;
    }

    .comment-avatar {
        width: 43px;
        height: 43px;
        border-radius: 50%;
        background: #76232d;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: bold;
        flex-shrink: 0;
    }

    .comment-user strong,
    .comment-author strong {
        display: block;
        font-size: 14px;
    }

    .comment-user span,
    .comment-author span {
        display: block;
        color: #8e8989;
        font-size: 12px;
        margin-top: 5px;
    }

    .comment-form textarea,
    .comment-edit-form textarea {
        width: 100%;
        min-height: 110px;
        margin-top: 22px;
        padding: 15px;
        resize: vertical;
        background: #0c0c0e;
        border: 1px solid #38292c;
        color: white;
        outline: none;
        font-family: Arial, sans-serif;
        font-size: 14px;
    }

    .comment-form textarea:focus,
    .comment-edit-form textarea:focus {
        border-color: #b8323b;
    }

    .comment-submit,
    .comment-edit-actions button {
        margin-top: 15px;
        padding: 12px 20px;
        background: #a92e38;
        color: white;
        border: none;
        cursor: pointer;
        font-size: 11px;
        letter-spacing: 1px;
        font-weight: bold;
        transition: .3s;
    }

    .comment-submit:hover,
    .comment-edit-actions button:hover {
        background: #d3424d;
    }

    .comment-content {
        margin-top: 22px;
        color: #c9c5c0;
        font-size: 14px;
        line-height: 1.7;
        white-space: pre-wrap;
        overflow-wrap: anywhere;
    }

    .comment-actions {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 13px;
        flex-shrink: 0;
    }

    .comment-actions form {
        display: flex;
        align-items: center;
        margin: 0;
        padding: 0;
        border: none;
        background: transparent;
    }

    .comment-actions button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 7px 4px;
        margin: 0;
        background: none;
        border: none;
        color: #c44a52;
        cursor: pointer;
        font-size: 10px;
        letter-spacing: 1px;
        line-height: 1;
    }

    .comment-actions button:hover {
        color: white;
    }

    .comment-edit-actions {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .comment-edit-actions button:last-child {
        background: #333;
    }

    .comment-login,
    .comments-empty {
        text-align: center;
        padding: 35px 20px;
        background: #141416;
        border: 1px solid #302326;
        margin-bottom: 25px;
    }

    .comment-login p {
        color: #aaa;
        margin-bottom: 15px;
    }

    .comment-login a {
        color: #e14b55;
        text-decoration: none;
        font-size: 12px;
        letter-spacing: 1px;
    }

    .comments-empty span {
        display: block;
        color: #b8323b;
        font-size: 28px;
        margin-bottom: 12px;
    }

    .comments-empty p {
        font-size: 13px;
        letter-spacing: 2px;
    }

    .comments-empty small {
        display: block;
        margin-top: 10px;
        color: #858080;
    }

    .comment-success {
        background: #17251b;
        border: 1px solid #31543a;
        color: #9bd3a4;
        padding: 13px 16px;
        margin-bottom: 20px;
        font-size: 13px;
    }

    .comment-error {
        color: #e14b55;
        font-size: 12px;
        margin-top: 10px;
    }

    @media (max-width: 600px) {
        .comments-section {
            margin-top: 55px;
        }

        .comments-heading h2 {
            font-size: 19px;
        }

        .comment-form,
        .comment-card {
            padding: 17px;
        }

        .comment-top {
            align-items: flex-start;
        }

        .comment-actions {
            margin-left: auto;
        }
    }
    .comments-section .comment-avatar {
        position: relative;
        overflow: hidden;
    }

    .comments-section .comment-avatar .avatar-initials {
        color: white;
        font-weight: bold;
        margin: 0;
        font-size: 14px;
    }

    .comment-avatar-image {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: 50%;
        background: #76232d;
    }
</style>

<script>
    function editarComentario(id) {
        document.getElementById('conteudo-' + id).style.display = 'none';
        document.getElementById('editar-' + id).style.display = 'block';
    }

    function cancelarEdicao(id) {
        document.getElementById('conteudo-' + id).style.display = 'block';
        document.getElementById('editar-' + id).style.display = 'none';
    }
</script>
