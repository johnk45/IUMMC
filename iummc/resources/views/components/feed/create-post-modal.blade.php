@props(['categories'])

{{-- ============================================================
     CREATE POST MODAL
     ============================================================ --}}
<div id="createPostModal"
     class="fixed inset-0 z-[9999] hidden"
     role="dialog"
     aria-modal="true"
     aria-labelledby="createPostModalTitle">

    {{-- Backdrop --}}
    <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" onclick="closeCreatePostModal()"></div>

    {{-- Modal panel --}}
    <div class="absolute inset-0 flex items-center justify-center p-4">
        <div class="bg-white w-full max-w-lg rounded-2xl shadow-2xl flex flex-col max-h-[90vh] overflow-hidden">

            {{-- Header --}}
            <div class="flex items-center justify-between px-5 py-3 border-b border-gray-200">
                <h2 id="createPostModalTitle" class="text-lg font-bold text-gray-900">Create post</h2>
                <button type="button"
                        onclick="closeCreatePostModal()"
                        class="w-8 h-8 rounded-full bg-gray-100 hover:bg-gray-200 text-gray-600 flex items-center justify-center transition"
                        aria-label="Close">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>

            {{-- Scrollable body --}}
            <div class="flex-1 overflow-y-auto p-5">

                {{-- Author row --}}
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-10 h-10 rounded-full bg-[#062c4f] text-[#f6c343] flex items-center justify-center font-bold flex-shrink-0 overflow-hidden">
                        @if (auth()->user()->profile?->profile_photo)
                            <img src="{{ Storage::disk('public')->url(auth()->user()->profile->profile_photo) }}"
                                 alt="{{ auth()->user()->full_name ?? auth()->user()->name }}"
                                 class="w-full h-full object-cover">
                        @else
                            {{ strtoupper(substr(auth()->user()->full_name ?? auth()->user()->name, 0, 1)) }}
                        @endif
                    </div>
                    <div>
                        <p class="font-bold text-[15px] text-gray-900">{{ auth()->user()->full_name ?? auth()->user()->name }}</p>
                        <p class="text-xs text-gray-500">🌍 Public</p>
                    </div>
                </div>

                {{-- Form --}}
                <form id="createPostForm" enctype="multipart/form-data">
                    @csrf

                    <textarea
                        name="body"
                        id="createPostTextarea"
                        rows="4"
                        placeholder="What's on your mind, {{ explode(' ', auth()->user()->full_name ?? auth()->user()->name)[0] }}?"
                        class="w-full resize-none border-0 p-0 text-lg placeholder-gray-400 focus:ring-0 focus:outline-none"
                        maxlength="5000"
                        oninput="this.style.height='auto'; this.style.height=(this.scrollHeight)+'px';"
                    ></textarea>

                    {{-- Error container --}}
                    <div id="createPostErrors" class="hidden mt-3 text-sm text-red-600 bg-red-50 border border-red-200 rounded-lg px-3 py-2"></div>

                    {{-- Image previews --}}
                    <div id="createPostPreview" class="hidden mt-4 grid grid-cols-2 sm:grid-cols-4 gap-2"></div>

                    {{-- Add to your post actions --}}
                    <div class="mt-4 border border-gray-200 rounded-xl px-3 py-2">
                        <div class="flex items-center justify-between">
                            <span class="text-sm font-semibold text-gray-700">Add to your post</span>
                            <div class="flex items-center gap-1">
                                <label for="createPostImageInput"
                                       class="w-9 h-9 rounded-full hover:bg-gray-100 flex items-center justify-center text-green-600 cursor-pointer transition"
                                       title="Photo">
                                    <i class="bi bi-image text-xl"></i>
                                </label>
                                <input type="file"
                                       id="createPostImageInput"
                                       name="images[]"
                                       accept="image/jpeg,image/png,image/webp,image/gif"
                                       multiple
                                       class="hidden">

                                <button type="button" disabled
                                        class="w-9 h-9 rounded-full flex items-center justify-center text-gray-300 cursor-not-allowed"
                                        title="Video — coming soon">
                                    <i class="bi bi-camera-video text-xl"></i>
                                </button>

                                <button type="button" disabled
                                        class="w-9 h-9 rounded-full flex items-center justify-center text-gray-300 cursor-not-allowed"
                                        title="Reel — coming soon">
                                    <i class="bi bi-camera-reels text-xl"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    {{-- Category picker --}}
                    <div class="mt-3">
                        <label for="createPostCategory" class="block text-xs font-semibold text-gray-600 mb-1">Category</label>
                        <select id="createPostCategory"
                                name="category_slug"
                                class="w-full text-sm border border-gray-300 rounded-lg px-3 py-2 bg-white focus:outline-none focus:ring-2 focus:ring-[#062c4f] focus:border-transparent">
                            <option value="">No category</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->slug }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Submit --}}
                    <button type="submit"
                            id="createPostSubmitBtn"
                            class="mt-4 w-full py-2.5 bg-[#062c4f] hover:bg-[#094a7d] text-white font-bold rounded-lg transition disabled:opacity-50 disabled:cursor-not-allowed">
                        <span class="create-post-btn-text">Post</span>
                        <span class="create-post-btn-spinner hidden">
                            <i class="bi bi-arrow-repeat animate-spin"></i> Posting…
                        </span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    // ================================================================
    // CREATE POST MODAL — open / close / submit
    // ================================================================
    (function () {
        const modal        = document.getElementById('createPostModal');
        const form         = document.getElementById('createPostForm');
        const textarea     = document.getElementById('createPostTextarea');
        const input        = document.getElementById('createPostImageInput');
        const preview      = document.getElementById('createPostPreview');
        const errorBox     = document.getElementById('createPostErrors');
        const submitBtn    = document.getElementById('createPostSubmitBtn');
        const submitText   = submitBtn?.querySelector('.create-post-btn-text');
        const submitSpin   = submitBtn?.querySelector('.create-post-btn-spinner');

        if (!modal || !form) return;

        let dataTransfer = new DataTransfer();
        const MAX_FILES   = 4;
        const MAX_SIZE    = 5 * 1024 * 1024;
        const VALID_TYPES = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];

        // ---- Open modal ----
        window.openCreatePostModal = function () {
            modal.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
            setTimeout(() => textarea?.focus(), 50);
        };

        // ---- Close modal ----
        window.closeCreatePostModal = function () {
            modal.classList.add('hidden');
            document.body.style.overflow = '';
            resetForm();
        };

        // ---- Reset form (after post or close) ----
        function resetForm() {
            form.reset();
            textarea.style.height = 'auto';
            dataTransfer = new DataTransfer();
            input.files = dataTransfer.files;
            preview.innerHTML = '';
            preview.classList.add('hidden');
            errorBox.classList.add('hidden');
            errorBox.innerHTML = '';
            if (submitBtn) submitBtn.disabled = false;
            submitText?.classList.remove('hidden');
            submitSpin?.classList.add('hidden');
        }

        // ---- Image selection + validation ----
        input?.addEventListener('change', function () {
            errorBox.classList.add('hidden');
            errorBox.innerHTML = '';

            for (const file of input.files) {
                if (dataTransfer.files.length >= MAX_FILES) {
                    showErrors([`Maximum ${MAX_FILES} images per post.`]);
                    break;
                }
                if (file.size > MAX_SIZE) {
                    showErrors([`"${file.name}" is larger than 5 MB.`]);
                    continue;
                }
                if (!VALID_TYPES.includes(file.type)) {
                    showErrors([`"${file.name}" is not a supported image.`]);
                    continue;
                }
                const dup = [...dataTransfer.files].some(f => f.name === file.name && f.size === file.size);
                if (dup) continue;
                dataTransfer.items.add(file);
            }
            input.files = dataTransfer.files;
            renderPreviews();
        });

        // ---- Render previews ----
        function renderPreviews() {
            preview.innerHTML = '';

            if (dataTransfer.files.length === 0) {
                preview.classList.add('hidden');
                return;
            }
            preview.classList.remove('hidden');

            [...dataTransfer.files].forEach((file, idx) => {
                const wrap = document.createElement('div');
                wrap.className = 'relative aspect-square rounded-lg overflow-hidden bg-gray-100 group';

                const img = document.createElement('img');
                img.src = URL.createObjectURL(file);
                img.alt = file.name;
                img.className = 'w-full h-full object-cover';

                const btn = document.createElement('button');
                btn.type = 'button';
                btn.className = 'absolute top-1 right-1 w-6 h-6 rounded-full bg-black/60 text-white text-sm hover:bg-red-600 transition flex items-center justify-center';
                btn.innerHTML = '&times;';
                btn.addEventListener('click', () => removeFile(idx));

                wrap.appendChild(img);
                wrap.appendChild(btn);
                preview.appendChild(wrap);
            });
        }

        function removeFile(index) {
            const newDT = new DataTransfer();
            [...dataTransfer.files].forEach((file, i) => {
                if (i !== index) newDT.items.add(file);
            });
            dataTransfer.items.clear();
            for (const f of newDT.files) dataTransfer.items.add(f);
            input.files = dataTransfer.files;
            renderPreviews();
        }

        function showErrors(messages) {
            errorBox.innerHTML = messages.map(m => `<div>• ${escapeHtml(m)}</div>`).join('');
            errorBox.classList.remove('hidden');
        }

        function escapeHtml(s) {
            const d = document.createElement('div');
            d.textContent = s;
            return d.innerHTML;
        }

        // ---- Submit via AJAX ----
        form.addEventListener('submit', function (e) {
            e.preventDefault();
            errorBox.classList.add('hidden');
            errorBox.innerHTML = '';

            if (submitBtn) submitBtn.disabled = true;
            submitText?.classList.add('hidden');
            submitSpin?.classList.remove('hidden');

            
            // Build FormData manually so we don't double-add files
            const fd = new FormData();
            fd.append('_token', document.querySelector('meta[name="csrf-token"]').content);
            fd.append('body', textarea.value.trim());

            const categorySelect = form.querySelector('select[name="category_slug"]');
            if (categorySelect && categorySelect.value) {
                fd.append('category_slug', categorySelect.value);
            }

            // Add images only once — from our accumulated DataTransfer
            [...dataTransfer.files].forEach(file => {
                fd.append('images[]', file, file.name);
            });


            fetch("{{ route('posts.store') }}", {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                },
                body: fd,
            })
            .then(async r => {
                const data = await r.json();
                if (!r.ok) {
                    // Extract validation errors
                    const errs = [];
                    if (data.errors) {
                        Object.values(data.errors).forEach(arr => arr.forEach(m => errs.push(m)));
                    } else if (data.message) {
                        errs.push(data.message);
                    } else {
                        errs.push('Something went wrong.');
                    }
                    throw { errors: errs };
                }
                return data;
            })
            .then(data => {
                if(data.html){
const feed = document.getElementById('feedContainer');

if(feed){
const temp = document.createElement('div');
temp.innerHTML = data.html.trim();
const newPost = temp.firstElementChild;

if(newPost){
//find the composer to insert after it
const composer = feed.querySelector('.create-post');

if(composer){
composer.insertAdjacentElement('afterend',newPost);
}else{
feed.prepend(newPost);
}
wirePostButtons(newPost);

//Highlight animation so the user notices the new Post
newPost.style.transition = 'background-color 0.6s ease';
newPost.style.backgroundColor = '#f3e8ff';
setTimeout(() =>{
newPost.style.backgroundColor = '';
},500);

//scroll to show the new post
newPost.scrollIntoView({behavior:'smooth',block:'center'});
}
}else{

console.warn('feedContainer not found - falling back to reload');
window.location.reload();
}
}
closeCreatePostModal();


            })
            .catch(err => {
                showErrors(err.errors || ['Something went wrong. Please try again.']);
                if (submitBtn) submitBtn.disabled = false;
                submitText?.classList.remove('hidden');
                submitSpin?.classList.add('hidden');
            });
        });

        // Close on Escape
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && !modal.classList.contains('hidden')) {
                closeCreatePostModal();
            }
        });

        // Re-wire the like & comment buttons on the newly prepended post
        function wirePostButtons(node) {
            const commentBtn = node.querySelector('.comment-toggle-btn');
            if (commentBtn && !commentBtn.dataset.wired) {
                commentBtn.dataset.wired = '1';
                commentBtn.addEventListener('click', function () {
                    const section = node.querySelector('.comments-section');
                    if (!section) return;
                    if (section.classList.contains('hidden')) {
                        section.classList.remove('hidden');
                        loadComments(node.dataset.postId, section);
                    } else {
                        section.classList.add('hidden');
                    }
                });
            }

            const commentForm = node.querySelector('.comment-form');
            if (commentForm && !commentForm.dataset.wired) {
                commentForm.dataset.wired = '1';
                commentForm.addEventListener('submit', function (e) {
                    e.preventDefault();
                    const inp = commentForm.querySelector('.comment-input');
                    const send = commentForm.querySelector('.comment-send-btn');
                    const body = inp.value.trim();
                    if (!body) return;
                    if (send) send.disabled = true;
                    postComment(commentForm.dataset.postId, body, null, commentForm, function () {
                        if (send) send.disabled = false;
                    });
                });
            }
        }
    })();
</script>