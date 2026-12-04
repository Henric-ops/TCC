<div class="fralda-item" data-fralda-item>
    <div class="fralda-item__header">
        <strong>Troca de fralda</strong>
        <button type="button" class="back-button" data-remove-fralda>Remover</button>
    </div>
    <div class="fralda-item__fields">
        <label>
            Horário real
            <input type="time" name="fraldas[{{ $indice }}][horario]" value="{{ $fralda['horario'] ?? '' }}" required>
        </label>
        <label class="fralda-item__check">
            <input type="hidden" name="fraldas[{{ $indice }}][xixi]" value="0">
            <input type="checkbox" name="fraldas[{{ $indice }}][xixi]" value="1" @checked(!empty($fralda['xixi']))>
            Xixi
        </label>
        <label class="fralda-item__check">
            <input type="hidden" name="fraldas[{{ $indice }}][coco]" value="0">
            <input type="checkbox" name="fraldas[{{ $indice }}][coco]" value="1" @checked(!empty($fralda['coco']))>
            Cocô
        </label>
        <label class="fralda-item__observation">
            Observação da troca (opcional)
            <textarea name="fraldas[{{ $indice }}][observacoes]" maxlength="500">{{ $fralda['observacoes'] ?? '' }}</textarea>
        </label>
    </div>
</div>
