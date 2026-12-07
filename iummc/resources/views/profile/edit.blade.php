<x-app-layout>
    <div class="bg-[#f4f6f8] min-h-screen pb-12 pt-[110px] sm:pt-[72px]">
        <div class="w-full max-w-[700px] mx-auto px-3 sm:px-4 mt-6">

            {{-- Header --}}
            <div class="mb-5">
                <h1 class="text-2xl font-bold text-gray-900">Edit Profile</h1>
                <p class="text-sm text-gray-600 mt-1">Update your personal information and IUMMC details.</p>
            </div>

            {{-- Success banner --}}
            @if (session('status') === 'profile-updated')
                <div class="bg-green-50 border border-green-200 text-green-800 rounded-lg px-4 py-3 mb-5 text-sm">
                    <i class="bi bi-check-circle-fill"></i> Profile updated successfully.
                </div>
            @endif

            {{-- ==========================================
                 PHOTOS SECTION — cover + avatar
                 ========================================== --}}
            <div class="bg-white rounded-xl shadow-sm overflow-hidden mb-5">
                {{-- Cover --}}
                <div class="relative h-40 sm:h-52 bg-gradient-to-br from-purple-700 via-violet-700 to-purple-900">
                    <img id="coverPreview"
                         src="{{ $user->profile?->cover_photo ? Storage::disk('public')->url($user->profile->cover_photo) : '' }}"
                         alt="Cover"
                         class="w-full h-full object-cover {{ $user->profile?->cover_photo ? '' : 'hidden' }}">

                    <button type="button"
                            onclick="document.getElementById('coverInput').click()"
                            class="absolute top-3 right-3 inline-flex items-center gap-2 px-3 py-1.5 bg-white/90 hover:bg-white text-gray-800 text-xs font-semibold rounded-lg shadow-sm transition">
                        <i class="bi bi-camera"></i>
                        Change cover
                    </button>
                    <input type="file" id="coverInput" accept="image/*" class="hidden">
                </div>

                {{-- Avatar + change button --}}
                <div class="px-5 sm:px-8 pb-6">
                    <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 -mt-14 sm:-mt-20">
                        <div class="flex-shrink-0 relative group">
                            <div class="w-28 h-28 sm:w-36 sm:h-36 rounded-full ring-4 ring-white bg-gradient-to-br from-purple-600 to-violet-700 text-white flex items-center justify-center text-5xl font-bold overflow-hidden shadow-lg">
                                <img id="avatarPreview"
                                     src="{{ $user->profile?->profile_photo ? Storage::disk('public')->url($user->profile->profile_photo) : '' }}"
                                     alt="Avatar"
                                     class="w-full h-full object-cover {{ $user->profile?->profile_photo ? '' : 'hidden' }}">
                                <span id="avatarInitial" class="{{ $user->profile?->profile_photo ? 'hidden' : '' }}">
                                    {{ strtoupper(substr($user->full_name ?? $user->name ?? '?', 0, 1)) }}
                                </span>
                            </div>

                            <button type="button"
                                    onclick="document.getElementById('avatarInput').click()"
                                    class="absolute inset-0 flex items-center justify-center bg-black/40 text-white rounded-full opacity-0 group-hover:opacity-100 transition cursor-pointer text-sm font-semibold"
                                    aria-label="Change profile photo">
                                <i class="bi bi-camera-fill text-2xl"></i>
                            </button>
                            <input type="file" id="avatarInput" accept="image/*" class="hidden">
                        </div>

                        <p class="text-xs text-gray-500 sm:text-right">
                            Click your photo to change it.<br>
                            JPG, PNG or WEBP. Max 3 MB.
                        </p>
                    </div>
                </div>
            </div>

            {{-- ==========================================
                 MAIN FORM
                 ========================================== --}}
            <form method="POST" action="{{ route('profile.update') }}">
                @csrf
                @method('patch')

                {{-- --------------------------------------
                     BASIC INFORMATION
                     -------------------------------------- --}}
                <div class="bg-white rounded-xl shadow-sm p-5 sm:p-6 mb-5">
                    <h2 class="text-lg font-bold text-gray-900 mb-4 flex items-center gap-2">
                        <i class="bi bi-person-fill text-purple-600"></i>
                        Basic Information
                    </h2>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="sm:col-span-2">
                            <label for="full_name" class="block text-sm font-semibold text-gray-700 mb-1">
                                Full Name <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="full_name" id="full_name"
                                   value="{{ old('full_name', $user->full_name ?? $user->name) }}"
                                   required maxlength="255"
                                   class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                            @error('full_name') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <input type="hidden" name="name" value="{{ old('name', $user->name) }}">

                        <div>
                            <label for="email" class="block text-sm font-semibold text-gray-700 mb-1">
                                Email <span class="text-red-500">*</span>
                            </label>
                            <input type="email" name="email" id="email"
                                   value="{{ old('email', $user->email) }}"
                                   required maxlength="255"
                                   class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                            @error('email') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="phone" class="block text-sm font-semibold text-gray-700 mb-1">Phone</label>
                            <input type="tel" name="phone" id="phone"
                                   value="{{ old('phone', $user->phone) }}"
                                   maxlength="20"
                                   class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                            @error('phone') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="course" class="block text-sm font-semibold text-gray-700 mb-1">Course / Program</label>
                            <input type="text" name="course" id="course"
                                   value="{{ old('course', $user->profile?->course) }}"
                                   maxlength="255" placeholder="e.g. MBChB, Nursing, Public Health"
                                   class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                            @error('course') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="year_of_study" class="block text-sm font-semibold text-gray-700 mb-1">Year of Study</label>
                            <select name="year_of_study" id="year_of_study"
                                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                                <option value="">Not specified</option>
                                @for ($y = 1; $y <= 7; $y++)
                                    <option value="{{ $y }}" @selected(old('year_of_study', $user->profile?->year_of_study) == $y)>
                                        Year {{ $y }}
                                    </option>
                                @endfor
                            </select>
                            @error('year_of_study') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="gender" class="block text-sm font-semibold text-gray-700 mb-1">Gender</label>
                            <select name="gender" id="gender"
                                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                                <option value="">Prefer not to say</option>
                                <option value="male" @selected(old('gender', $user->profile?->gender) === 'male')>Male</option>
                                <option value="female" @selected(old('gender', $user->profile?->gender) === 'female')>Female</option>
                                <option value="prefer_not_to_say" @selected(old('gender', $user->profile?->gender) === 'prefer_not_to_say')>Prefer not to say</option>
                            </select>
                        </div>

                        <div>
                            <label for="location" class="block text-sm font-semibold text-gray-700 mb-1">Location</label>
                            <input type="text" name="location" id="location"
                                   value="{{ old('location', $user->profile?->location) }}"
                                   maxlength="255" placeholder="e.g. Nairobi, Kenya"
                                   class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                        </div>

                        <div class="sm:col-span-2">
                            <label for="bio" class="block text-sm font-semibold text-gray-700 mb-1">Bio</label>
                            <textarea name="bio" id="bio" rows="3" maxlength="1000"
                                      placeholder="Tell the community a little about yourself…"
                                      class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent resize-none">{{ old('bio', $user->profile?->bio) }}</textarea>
                            @error('bio') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </div>

                {{-- --------------------------------------
                     IUMMC INFORMATION
                     -------------------------------------- --}}
                <div class="bg-white rounded-xl shadow-sm p-5 sm:p-6 mb-5">
                    <h2 class="text-lg font-bold text-gray-900 mb-4 flex items-center gap-2">
                        <i class="bi bi-heart-pulse-fill text-purple-600"></i>
                        IUMMC Information
                    </h2>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="ministry_focus" class="block text-sm font-semibold text-gray-700 mb-1">Ministry Focus</label>
                            <input type="text" name="ministry_focus" id="ministry_focus"
                                   value="{{ old('ministry_focus', $user->profile?->ministry_focus) }}"
                                   maxlength="100" placeholder="e.g. Health evangelism"
                                   class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                        </div>

                        <div>
                            <label for="availability" class="block text-sm font-semibold text-gray-700 mb-1">Availability</label>
                            <select name="availability" id="availability"
                                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                                <option value="available" @selected(old('availability', $user->profile?->availability) === 'available')>Available</option>
                                <option value="busy" @selected(old('availability', $user->profile?->availability) === 'busy')>Busy</option>
                                <option value="on_mission" @selected(old('availability', $user->profile?->availability) === 'on_mission')>On mission</option>
                                <option value="not_available" @selected(old('availability', $user->profile?->availability) === 'not_available')>Not available</option>
                            </select>
                        </div>

                        <div class="sm:col-span-2">
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Languages</label>
                            <input type="text" name="languages_input" id="languagesInput"
                                   placeholder="Type a language and press Enter (e.g. English)"
                                   class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                            <div id="languagesChips" class="flex flex-wrap gap-1.5 mt-2"></div>
                            {{-- Hidden inputs — populated by JS --}}
                            <div id="languagesHidden"></div>
                        </div>

                        <div class="sm:col-span-2">
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Interests</label>
                            <input type="text" name="interests_input" id="interestsInput"
                                   placeholder="Type an interest and press Enter (e.g. nutrition)"
                                   class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                            <div id="interestsChips" class="flex flex-wrap gap-1.5 mt-2"></div>
                            <div id="interestsHidden"></div>
                        </div>

                        <div class="sm:col-span-2">
                            <label for="certifications" class="block text-sm font-semibold text-gray-700 mb-1">Certifications</label>
                            <textarea name="certifications" id="certifications" rows="2" maxlength="1000"
                                      placeholder="e.g. Certified First Aid Instructor, Registered Nurse"
                                      class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent resize-none">{{ old('certifications', $user->profile?->certifications) }}</textarea>
                        </div>

                        <div class="sm:col-span-2">
                            <label for="missionary_experience" class="block text-sm font-semibold text-gray-700 mb-1">Missionary Experience</label>
                            <textarea name="missionary_experience" id="missionary_experience" rows="3" maxlength="2000"
                                      placeholder="Describe any past missionary or outreach experience…"
                                      class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent resize-none">{{ old('missionary_experience', $user->profile?->missionary_experience) }}</textarea>
                        </div>
                    </div>
                </div>

                {{-- Actions --}}
                <div class="flex items-center justify-end gap-3">
                    <a href="{{ route('profile.show', auth()->user()) }}"
                       class="px-5 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-800 font-bold rounded-lg transition text-sm">
                        Cancel
                    </a>
                    <button type="submit"
                            class="px-5 py-2.5 bg-purple-700 hover:bg-purple-800 text-white font-bold rounded-lg transition text-sm shadow-sm">
                        <i class="bi bi-check2"></i> Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- ==========================================================
         JS — avatar/cover upload + chips
         ========================================================== --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            async function uploadImage(input, preview, field, url, maxSize, label, fallback = null) {
                const file = input.files[0];
                if (!file) return;

                if (!['image/jpeg', 'image/png', 'image/webp'].includes(file.type)) {
                    alert(`${label} must be a JPG, PNG, or WEBP image.`);
                    input.value = '';
                    return;
                }

                if (file.size > maxSize) {
                    alert(`${label} must be smaller than ${maxSize / (1024 * 1024)} MB.`);
                    input.value = '';
                    return;
                }

                const previousSrc = preview.getAttribute('src');
                const wasHidden = preview.classList.contains('hidden');
                const fallbackWasHidden = fallback?.classList.contains('hidden');
                const previewUrl = URL.createObjectURL(file);
                preview.src = previewUrl;
                preview.classList.remove('hidden');
                fallback?.classList.add('hidden');

                try {
                    const formData = new FormData();
                    formData.append(field, file);
                    const response = await fetch(url, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            'Accept': 'application/json',
                        },
                        body: formData,
                    });
                    const data = await response.json();

                    if (!response.ok || !data.success || !data.url) {
                        throw new Error(data.message || `Could not upload ${label.toLowerCase()}.`);
                    }

                    preview.src = data.url;
                } catch (error) {
                    if (previousSrc) {
                        preview.src = previousSrc;
                    } else {
                        preview.removeAttribute('src');
                    }
                    preview.classList.toggle('hidden', wasHidden);
                    if (fallback && fallbackWasHidden !== undefined) {
                        fallback.classList.toggle('hidden', fallbackWasHidden);
                    }
                    alert(error instanceof Error ? error.message : `Could not upload ${label.toLowerCase()}. Please try again.`);
                } finally {
                    URL.revokeObjectURL(previewUrl);
                    input.value = '';
                }
            }

            document.getElementById('avatarInput')?.addEventListener('change', function () {
                uploadImage(
                    this,
                    document.getElementById('avatarPreview'),
                    'avatar',
                    "{{ route('profile.avatar') }}",
                    3 * 1024 * 1024,
                    'Avatar',
                    document.getElementById('avatarInitial')
                );
            });

            document.getElementById('coverInput')?.addEventListener('change', function () {
                uploadImage(
                    this,
                    document.getElementById('coverPreview'),
                    'cover',
                    "{{ route('profile.cover') }}",
                    5 * 1024 * 1024,
                    'Cover'
                );
            });

            // ============================================================
            // Chip input (languages + interests)
            // ============================================================
            function setupChipInput(config) {
                const { inputId, chipsId, hiddenId, fieldName, initialItems } = config;
                const input  = document.getElementById(inputId);
                const chips  = document.getElementById(chipsId);
                const hidden = document.getElementById(hiddenId);

                if (!input || !chips || !hidden) return;

                const items = Array.isArray(initialItems) ? [...initialItems] : [];

                function render() {
                    chips.innerHTML = '';
                    hidden.innerHTML = '';

                    items.forEach((item, idx) => {
                        const chip = document.createElement('span');
                        chip.className = 'inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-purple-50 text-purple-700 text-xs font-medium';
                        const label = document.createElement('span');
                        label.textContent = item;
                        chip.appendChild(label);

                        const removeBtn = document.createElement('button');
                        removeBtn.type = 'button';
                        removeBtn.className = 'hover:text-red-500 ml-1';
                        removeBtn.textContent = '×';
                        removeBtn.setAttribute('aria-label', `Remove ${item}`);
                        removeBtn.addEventListener('click', function () {
                            items.splice(idx, 1);
                            render();
                        });
                        chip.appendChild(removeBtn);
                        chips.appendChild(chip);

                        const inp = document.createElement('input');
                        inp.type = 'hidden';
                        inp.name = `${fieldName}[]`;
                        inp.value = item;
                        hidden.appendChild(inp);
                    });
                }

                input.addEventListener('keydown', function (e) {
                    if (e.key === 'Enter') {
                        e.preventDefault();
                        const val = input.value.trim();
                        if (!val) return;
                        if (items.includes(val)) { input.value = ''; return; }
                        items.push(val);
                        input.value = '';
                        render();
                    }
                });
                render();
                render();
            }

            // Initialize both chip inputs
            setupChipInput({
                inputId:      'languagesInput',
                chipsId:      'languagesChips',
                hiddenId:     'languagesHidden',
                fieldName:    'languages',
                initialItems: @json($user->profile?->languages ?? []),
            });

            setupChipInput({
                inputId:      'interestsInput',
                chipsId:      'interestsChips',
                hiddenId:     'interestsHidden',
                fieldName:    'interests',
                initialItems: @json($user->profile?->interests ?? []),
            });
        });
    </script>
</x-app-layout>