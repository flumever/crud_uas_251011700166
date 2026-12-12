<form method="post" action="{{ route('pesan.kirim') }}" class="panel row g-2 m-0">@csrf
@isset($alat)<input type="hidden" name="alat_id" value="{{ $alat->id_alat }}"><h2>Interested in {{ $alat->nama_alat }}?</h2>@endisset
@foreach(['nama'=>['text','Name'],'email'=>['email','Email'],'telepon'=>['tel','Phone (optional)']] as $n=>[$t,$l])<div class="col-md-4"><label for="{{ $n }}">{{ $l }}</label><input id="{{ $n }}" type="{{ $t }}" name="{{ $n }}" value="{{ old($n) }}" class="form-control @error($n) is-invalid @enderror" @required($n!='telepon')>@error($n)<div class="invalid-feedback">{{ $message }}</div>@enderror</div>@endforeach
<div class="col-12"><label for="isi">Message</label><textarea id="isi" name="isi" rows="4" class="form-control @error('isi') is-invalid @enderror" required>{{ old('isi') }}</textarea>@error('isi')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
<div class="col-12"><button class="btn btn-main">Send message</button></div></form>
