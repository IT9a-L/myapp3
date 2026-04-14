<x-layout>
    <form method="POST" action="/notes">
        @csrf
        <div class="col-span-full">
            <label for="note" class="block text-sm/6 font-medium text-white">Digital Notebook</label>
            <div class="mt-2">
                <textarea id="note" name="note" rows="3" required
                    class="block w-full rounded-md bg-white/5 px-3 py-1.5 text-base text-white outline-1 -outline-offset-1 outline-white/10 placeholder:text-gray-500 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-500 sm:text-sm/6"></textarea>
            </div>
            <p class="mt-3 text-sm/6 text-gray-400">Write your notes here.</p>
        </div>
        <div class="mt-6 flex items-center justify-end gap-x-6">
            <button type="submit"
                class="rounded-md bg-indigo-500 px-3 py-2 text-sm font-semibold text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-500">Save</button>
        </div>
    </form>
    <div>
        @if ($notes->count())
            <h1 class="text-white font-bold">Saved Notes</h1>
            <ul class="text-white pl-4 mt-5">
                @foreach ($notes as $note)
                    <li>{{ $note->description }}</li>
                @endforeach
            </ul>
        @endif


    </div>
</x-layout>