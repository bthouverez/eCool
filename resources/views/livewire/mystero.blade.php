<div>
    <div id="mystero_header">
        <div>
            <label for="lignes" class="mb-2 text-sm font-medium text-gray-900 dark:text-gray-300">Rows : </label>
            <input id="lignes" type="number" wire:model="nb_lignes" />
            <label for="colonnes" class="mb-2 text-sm font-medium text-gray-900 dark:text-gray-300">Columns : </label>
            <input id="colonnes" type="number" wire:model="nb_colonnes" />
{{--            <label for="longueur">Width : </label>--}}
{{--            <input id="longueur" type="number" wire:model="longueur" />--}}
            <button class="btn btn-primary" wire:click='reveal'>Reveal</button>
            <button class="btn btn-primary" wire:click='next' {{ empty($IMAGES) ? 'disabled' : '' }}>Next</button>

            <label for="default-range" class="block mb-2 text-sm font-medium text-gray-900 dark:text-gray-300">Grid size ({{ $longueur }})</label>
            <input id="default-range" type="range" wire:model="longueur"
                   min="300" max="1500"
                   class="w-80 h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer dark:bg-gray-700">


        </div>
    </div>
    <div id="imgContainer" style="
        width: {{ $longueur }}px;
        height: {{ $hauteur }}px;
        ">
        <img
            src="{{ $image }}"
            alt="image mystere"
            width="{{ $longueur }}"
            height="{{ $hauteur }}"
        >
    </div>
    @if($show_grid)
        <div id="grid"
             style="
               width: {{ $longueur }}px;
               height: {{ $hauteur }}px;
           margin-top: -{{ $hauteur }}px;
               "
        >
            @foreach(range(0, $nb_lignes*$nb_colonnes-1) as $i)
                <div class="box
                @foreach($box_opened as $box)
                 @if($box == $i+1)
                    {{ 'opened' }}
                    @break
                 @endif
                @endforeach
                "
                     style="
                    width: {{ $longueur_case }}px;
                    height: {{ $hauteur_case }}px;
                "
                     wire:click="$emit('boxClicked', {{ $i+1 }})">
                    {{ $i+1 }}
                </div>
            @endforeach
        </div>
    @endif
    <div id="mystero_footer">
        <h2>{{ $number_text }}</h2>
        @if($WITH_PEXELS)
            <p>Photos provided by <a href="https://www.pexels.com">Pexels</a></p>
        @endif

    </div>
</div>
