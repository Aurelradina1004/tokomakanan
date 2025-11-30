@php
    use Illuminate\Support\Facades\Storage;

    $recipe = $recipe ?? null;
    $oldCategories = collect(old('category_ids', $recipe?->categories->pluck('id')->all() ?? []))->map(fn ($id) => (int) $id);
    $coverUrl = $recipe?->cover_image_path ? Storage::url($recipe->cover_image_path) : null;
@endphp

<div class="space-y-8">
    <!-- Main Information Section -->
    <div class="bg-gradient-to-br from-pink-50 to-purple-50 dark:from-pink-950 dark:to-purple-950 shadow-xl border border-pink-100/60 dark:border-pink-800/60 rounded-3xl p-6">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h3 class="text-xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-pink-500 to-purple-500">Informasi Utama</h3>
                <p class="text-sm text-slate-600 dark:text-slate-300">Lengkapi detail dasar resep agar mudah ditemukan.</p>
            </div>
            <div class="w-12 h-12 rounded-full bg-gradient-to-br from-pink-400 to-purple-400 flex items-center justify-center text-white">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2h2v-2H8v-2h2v-2h2v2h2v2h-2v2h2v-2h2v2z" />
                </svg>
            </div>
        </div>

        <div class="grid gap-6 md:grid-cols-2">
            <div class="space-y-5">
                <div>
                    <label for="title" class="flex items-center gap-2 text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">
                        <span class="text-pink-500">📝</span>
                        Judul Resep
                    </label>
                    <input id="title" name="title" type="text"
                        class="mt-1 block w-full rounded-xl border-pink-200 dark:border-pink-800 bg-white dark:bg-slate-900 text-slate-900 dark:text-white px-4 py-3 focus:outline-none focus:ring-2 focus:ring-pink-500 focus:border-transparent transition-all duration-200"
                        value="{{ old('title', $recipe->title ?? '') }}" required autofocus>
                    @error('title')
                        <p class="mt-2 text-sm text-pink-600 dark:text-pink-400">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="slug" class="flex items-center gap-2 text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">
                        <span class="text-pink-500">🔗</span>
                        Slug (Opsional)
                    </label>
                    <input id="slug" name="slug" type="text"
                        class="mt-1 block w-full rounded-xl border-pink-200 dark:border-pink-800 bg-white dark:bg-slate-900 text-slate-900 dark:text-white px-4 py-3 focus:outline-none focus:ring-2 focus:ring-pink-500 focus:border-transparent transition-all duration-200"
                        value="{{ old('slug', $recipe->slug ?? '') }}">
                    <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Biarkan kosong untuk generate otomatis.</p>
                    @error('slug')
                        <p class="mt-2 text-sm text-pink-600 dark:text-pink-400">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="subtitle" class="flex items-center gap-2 text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">
                        <span class="text-pink-500">💭</span>
                        Subjudul
                    </label>
                    <input id="subtitle" name="subtitle" type="text"
                        class="mt-1 block w-full rounded-xl border-pink-200 dark:border-pink-800 bg-white dark:bg-slate-900 text-slate-900 dark:text-white px-4 py-3 focus:outline-none focus:ring-2 focus:ring-pink-500 focus:border-transparent transition-all duration-200"
                        value="{{ old('subtitle', $recipe->subtitle ?? '') }}">
                    @error('subtitle')
                        <p class="mt-2 text-sm text-pink-600 dark:text-pink-400">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="summary" class="flex items-center gap-2 text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">
                        <span class="text-pink-500">🌟</span>
                        Ringkasan
                    </label>
                    <textarea id="summary" name="summary" rows="4" 
                        class="mt-1 block w-full rounded-xl border-pink-200 dark:border-pink-800 bg-white dark:bg-slate-900 text-slate-900 dark:text-white px-4 py-3 focus:outline-none focus:ring-2 focus:ring-pink-500 focus:border-transparent transition-all duration-200" 
                        placeholder="Deskripsikan resep Anda dalam 1-2 kalimat">{{ old('summary', $recipe->summary ?? '') }}</textarea>
                    <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Gunakan 1-2 kalimat untuk menggambarkan keunikan dessert ini.</p>
                    @error('summary')
                        <p class="mt-2 text-sm text-pink-600 dark:text-pink-400">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="space-y-5">
                <div>
                    <label for="cover" class="flex items-center gap-2 text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">
                        <span class="text-pink-500">📸</span>
                        Cover
                    </label>
                    <div
                        class="flex items-center gap-4"
                        x-data="{
                            sessionKey: 'recipe-cover-preview',
                            defaultUrl: @js($coverUrl),
                            previewUrl: @js($coverUrl),
                            init() {
                                if (this.defaultUrl) {
                                    sessionStorage.removeItem(this.sessionKey);
                                    this.previewUrl = this.defaultUrl;
                                } else {
                                    const stored = sessionStorage.getItem(this.sessionKey);
                                    if (stored) {
                                        this.previewUrl = stored;
                                    }
                                }
                            },
                            updatePreview(event) {
                                const [file] = event.target.files || [];
                                if (!file) {
                                    this.clearPreview();
                                    return;
                                }

                                const reader = new FileReader();
                                reader.onload = (e) => {
                                    this.previewUrl = e.target?.result || null;
                                    if (this.previewUrl) {
                                        sessionStorage.setItem(this.sessionKey, this.previewUrl);
                                    }
                                };
                                reader.readAsDataURL(file);
                            },
                            clearPreview() {
                                this.previewUrl = this.defaultUrl;
                                this.$refs.fileInput.value = '';
                                sessionStorage.removeItem(this.sessionKey);
                            }
                        }"
                    >
                        <div class="relative w-24 h-24 rounded-xl border-2 border-dashed border-pink-200 dark:border-pink-800 overflow-hidden flex items-center justify-center bg-white/60 dark:bg-slate-900/60">
                            <template x-if="previewUrl">
                                <img :src="previewUrl" alt="Preview cover" class="w-full h-full object-cover">
                            </template>
                            <template x-if="!previewUrl">
                                <div class="flex flex-col items-center justify-center text-xs text-slate-400 dark:text-slate-500 gap-1">
                                    <span class="text-lg">🍰</span>
                                    <span>Preview</span>
                                </div>
                            </template>
                        </div>
                        <div class="flex-1 space-y-2">
                            <input
                                id="cover_image"
                                name="cover_image"
                                type="file"
                                accept="image/*"
                                x-ref="fileInput"
                                @change="updatePreview($event)"
                                class="mt-1 block w-full rounded-xl border-pink-200 dark:border-pink-800 bg-white dark:bg-slate-900 text-slate-900 dark:text-white px-4 py-3 focus:outline-none focus:ring-2 focus:ring-pink-500 focus:border-transparent transition-all duration-200 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-pink-50 file:text-pink-700 hover:file:bg-pink-100"
                            >
                            <button
                                type="button"
                                class="inline-flex items-center gap-2 text-xs font-semibold text-slate-500 dark:text-slate-400 hover:text-pink-500 dark:hover:text-pink-400 transition-colors"
                                x-show="previewUrl && previewUrl !== defaultUrl"
                                x-cloak
                                @click="clearPreview()"
                            >
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                                Hapus gambar terpilih
                            </button>
                        </div>
                    </div>
                    <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Resolusi ideal 1200x900px dengan pencahayaan yang baik.</p>
                    @error('cover_image')
                        <p class="mt-2 text-sm text-pink-600 dark:text-pink-400">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="difficulty" class="flex items-center gap-2 text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">
                        <span class="text-pink-500">⚡</span>
                        Tingkat Kesulitan
                    </label>
                    <div class="grid grid-cols-3 gap-3">
                        @foreach (['easy' => 'Mudah', 'medium' => 'Sedang', 'hard' => 'Sulit'] as $value => $label)
                            <label class="relative">
                                <input type="radio" name="difficulty" value="{{ $value }}" 
                                    class="peer sr-only"
                                    @checked(old('difficulty', $recipe->difficulty ?? 'medium') === $value)>
                                <div class="p-3 rounded-xl border-2 border-pink-200 dark:border-pink-800 bg-white dark:bg-slate-900 text-center cursor-pointer peer-checked:border-pink-500 peer-checked:bg-pink-50 dark:peer-checked:bg-pink-900/30 peer-checked:text-pink-600 dark:peer-checked:text-pink-400 transition-all duration-200">
                                    <span class="text-sm font-medium">{{ $label }}</span>
                                </div>
                            </label>
                        @endforeach
                    </div>
                    @error('difficulty')
                        <p class="mt-2 text-sm text-pink-600 dark:text-pink-400">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="category_ids" class="flex items-center gap-2 text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">
                        <span class="text-pink-500">🏷️</span>
                        Kategori
                    </label>
                    <div class="space-y-2">
                        @foreach ($categories as $category)
                            <label class="flex items-center p-3 rounded-xl border border-pink-200 dark:border-pink-800 bg-white dark:bg-slate-900 cursor-pointer hover:bg-pink-50 dark:hover:bg-pink-900/20 transition-all duration-200">
                                <input type="checkbox" name="category_ids[]" value="{{ $category->id }}" 
                                    class="rounded border-pink-300 text-pink-500 focus:ring-pink-500 focus:ring-offset-0"
                                    @checked($oldCategories->contains($category->id))>
                                <span class="ml-3 text-sm font-medium">{{ $category->name }}</span>
                            </label>
                        @endforeach
                    </div>
                    <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Pilih minimal satu kategori.</p>
                    @error('category_ids')
                        <p class="mt-2 text-sm text-pink-600 dark:text-pink-400">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>
    </div>

    <!-- Recipe Details Section -->
    <div class="bg-gradient-to-br from-purple-50 to-pink-50 dark:from-purple-950 dark:to-pink-950 shadow-xl border border-purple-100/60 dark:border-purple-800/60 rounded-3xl p-6">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h3 class="text-xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-purple-500 to-pink-500">Detail Resep</h3>
                <p class="text-sm text-slate-600 dark:text-slate-300">Informasi penting untuk membantu pembaca.</p>
            </div>
            <div class="w-12 h-12 rounded-full bg-gradient-to-br from-purple-400 to-pink-400 flex items-center justify-center text-white">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 7a2 2 0 012 2h2a2 2 0 012-2M9 11a2 2 0 012 2h2a2 2 0 012-2" />
                </svg>
            </div>
        </div>

        <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-4">
            <div>
                <label for="prep_time_minutes" class="flex items-center gap-2 text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">
                    <span class="text-purple-500">⏱️</span>
                    Persiapan (menit)
                </label>
                <input id="prep_time_minutes" name="prep_time_minutes" type="number" min="0"
                    class="mt-1 block w-full rounded-xl border-purple-200 dark:border-purple-800 bg-white dark:bg-slate-900 text-slate-900 dark:text-white px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all duration-200"
                    value="{{ old('prep_time_minutes', $recipe->prep_time_minutes ?? '') }}">
            </div>

            <div>
                <label for="cook_time_minutes" class="flex items-center gap-2 text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">
                    <span class="text-purple-500">🔥</span>
                    Memasak (menit)
                </label>
                <input id="cook_time_minutes" name="cook_time_minutes" type="number" min="0"
                    class="mt-1 block w-full rounded-xl border-purple-200 dark:border-purple-800 bg-white dark:bg-slate-900 text-slate-900 dark:text-white px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all duration-200"
                    value="{{ old('cook_time_minutes', $recipe->cook_time_minutes ?? '') }}">
            </div>

            <div>
                <label for="additional_time_minutes" class="flex items-center gap-2 text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">
                    <span class="text-purple-500">⏰</span>
                    Tambahan (menit)
                </label>
                <input id="additional_time_minutes" name="additional_time_minutes" type="number" min="0"
                    class="mt-1 block w-full rounded-xl border-purple-200 dark:border-purple-800 bg-white dark:bg-slate-900 text-slate-900 dark:text-white px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all duration-200"
                    value="{{ old('additional_time_minutes', $recipe->additional_time_minutes ?? '') }}">
            </div>

            <div>
                <label for="servings" class="flex items-center gap-2 text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">
                    <span class="text-purple-500">🍽️</span>
                    Porsi
                </label>
                <input id="servings" name="servings" type="number" min="1"
                    class="mt-1 block w-full rounded-xl border-purple-200 dark:border-purple-800 bg-white dark:bg-slate-900 text-slate-900 dark:text-white px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all duration-200"
                    value="{{ old('servings', $recipe->servings ?? 1) }}" required>
                @error('servings')
                    <p class="mt-2 text-sm text-purple-600 dark:text-purple-400">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="mt-6">
            <label for="calories_per_serving" class="flex items-center gap-2 text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">
                <span class="text-purple-500">🔥</span>
                Kalori / Porsi
            </label>
            <input id="calories_per_serving" name="calories_per_serving" type="number" min="0"
                class="mt-1 block w-full rounded-xl border-purple-200 dark:border-purple-800 bg-white dark:bg-slate-900 text-slate-900 dark:text-white px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all duration-200"
                value="{{ old('calories_per_serving', $recipe->calories_per_serving ?? '') }}">
            <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Opsional, berikan informasi gizi untuk pembaca.</p>
        </div>
    </div>

    <!-- Recipe Content Section -->
    <div class="bg-gradient-to-br from-rose-50 to-purple-50 dark:from-rose-950 dark:to-purple-950 shadow-xl border border-rose-100/60 dark:border-rose-800/60 rounded-3xl p-6">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h3 class="text-xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-rose-500 to-purple-500">Konten Resep</h3>
                <p class="text-sm text-slate-600 dark:text-slate-300">Tulis bahan dan langkah secara rinci.</p>
            </div>
            <div class="w-12 h-12 rounded-full bg-gradient-to-br from-rose-400 to-purple-400 flex items-center justify-center text-white">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
            </div>
        </div>

        <div class="space-y-6">
            <div>
                <label for="ingredients" class="flex items-center gap-2 text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">
                    <span class="text-rose-500">🥄</span>
                    Bahan-bahan
                </label>
                <textarea id="ingredients" name="ingredients" rows="8" 
                    class="mt-1 block w-full rounded-xl border-rose-200 dark:border-rose-800 bg-white dark:bg-slate-900 text-slate-900 dark:text-white px-4 py-3 focus:outline-none focus:ring-2 focus:ring-rose-500 focus:border-transparent transition-all duration-200" 
                    placeholder="Gunakan baris baru untuk setiap bahan">{{ old('ingredients', $recipe->ingredients ?? '') }}</textarea>
                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Contoh: 200g tepung terigu, 100g gula pasir, 2 butir telur</p>
                @error('ingredients')
                    <p class="mt-2 text-sm text-rose-600 dark:text-rose-400">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="instructions" class="flex items-center gap-2 text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">
                    <span class="text-rose-500">👩‍🍳</span>
                    Langkah-langkah
                </label>
                <textarea id="instructions" name="instructions" rows="10" 
                    class="mt-1 block w-full rounded-xl border-rose-200 dark:border-rose-800 bg-white dark:bg-slate-900 text-slate-900 dark:text-white px-4 py-3 focus:outline-none focus:ring-2 focus:ring-rose-500 focus:border-transparent transition-all duration-200" 
                    placeholder="Gunakan baris baru untuk setiap langkah">{{ old('instructions', $recipe->instructions ?? '') }}</textarea>
                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Contoh: 1. Campur tepung dan gula dalam mangkuk. 2. Kocok hingga merata.</p>
                @error('instructions')
                    <p class="mt-2 text-sm text-rose-600 dark:text-rose-400">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="tips" class="flex items-center gap-2 text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">
                    <span class="text-rose-500">💡</span>
                    Tips & Trik
                </label>
                <textarea id="tips" name="tips" rows="4" 
                    class="mt-1 block w-full rounded-xl border-rose-200 dark:border-rose-800 bg-white dark:bg-slate-900 text-slate-900 dark:text-white px-4 py-3 focus:outline-none focus:ring-2 focus:ring-rose-500 focus:border-transparent transition-all duration-200" 
                    placeholder="Bagikan insight khusus">{{ old('tips', $recipe->tips ?? '') }}</textarea>
                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Bagikan tips, alternatif bahan, atau cara plating yang menarik.</p>
                @error('tips')
                    <p class="mt-2 text-sm text-rose-600 dark:text-rose-400">{{ $message }}</p>
                @enderror
            </div>
        </div>
    </div>

    <!-- Publishing Options Section -->
    <div class="bg-gradient-to-br from-purple-50 to-pink-50 dark:from-purple-950 dark:to-pink-950 shadow-xl border border-purple-100/60 dark:border-purple-800/60 rounded-3xl p-6">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h3 class="text-xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-purple-500 to-pink-500">Opsi Publikasi</h3>
                <p class="text-sm text-slate-600 dark:text-slate-300">Atur kapan dan bagaimana resep ini ditampilkan.</p>
            </div>
            <div class="w-12 h-12 rounded-full bg-gradient-to-br from-purple-400 to-pink-400 flex items-center justify-center text-white">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
            </div>
        </div>

        <div class="grid gap-6 md:grid-cols-2">
            <div class="space-y-4">
                <div class="flex items-center">
                    <input type="checkbox" name="is_published" value="1" id="is_published" 
                        class="w-5 h-5 rounded border-purple-300 text-purple-500 focus:ring-purple-400"
                        @checked(old('is_published', $recipe->is_published ?? false))>
                    <label for="is_published" class="ml-3 text-sm font-medium text-slate-700 dark:text-slate-300">
                        Publikasikan resep ini
                    </label>
                </div>
                <p class="text-xs text-slate-500 dark:text-slate-400">Resep akan langsung terlihat oleh pengunjung</p>
            </div>

            <div class="space-y-4">
                <div>
                    <label for="published_at" class="flex items-center gap-2 text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">
                        <span class="text-purple-500">📅</span>
                        Tanggal Publikasi
                    </label>
                    <input id="published_at" name="published_at" type="datetime-local"
                        class="mt-1 block w-full rounded-xl border-purple-200 dark:border-purple-800 bg-white dark:bg-slate-900 text-slate-900 dark:text-white px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all duration-200"
                        value="{{ old('published_at', $recipe?->published_at?->format('Y-m-d\\TH:i')) }}">
                    <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Biarkan kosong untuk publikasi segera</p>
                    @error('published_at')
                        <p class="mt-2 text-sm text-purple-600 dark:text-purple-400">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="total_time_minutes" class="flex items-center gap-2 text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">
                        <span class="text-purple-500">⏱️</span>
                        Total Waktu (menit)
                    </label>
                    <input id="total_time_minutes" name="total_time_minutes" type="number" min="0"
                        class="mt-1 block w-full rounded-xl border-purple-200 dark:border-purple-800 bg-white dark:bg-slate-900 text-slate-900 dark:text-white px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all duration-200"
                        value="{{ old('total_time_minutes', $recipe->total_time_minutes ?? '') }}">
                    <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Isi jika ingin menampilkan total durasi secara manual</p>
                </div>
            </div>
        </div>
    </div>
</div>