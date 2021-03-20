<div>
    <div>
        <label for="lignes">lignes</label>
        <input type="number" wire:model="nb_lignes" />
        <label for="colonnes">colonnes</label>
        <input type="number" wire:model="nb_colonnes" />
    </div>

    <div id="imgContainer" style="
        width: {{ $longueur }}px;
        height: {{ $hauteur }}px;
        background: url('{{$image}}');
         "
    >
        <img
            src="{{ $image }}"
            alt="image mystere"
            width="{{ $longueur }}"
            height="{{ $hauteur }}";
        >
    </div>
    <table class="table"
           style="
               width: {{ $longueur }}px;
               height: {{ $hauteur }}px;
               margin-top: -{{ $hauteur }}px;
               "
    >
        @foreach(range(0, $nb_lignes-1) as $l)
            <tr>
            @foreach(range(0, $nb_colonnes-1) as $c)
                <td class="td">
                         {{ $l*$nb_colonnes+$c+1 }}
                </td>
            @endforeach
            </tr>
        @endforeach
    </table>
</div>
