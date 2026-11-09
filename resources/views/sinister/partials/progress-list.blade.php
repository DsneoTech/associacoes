<div class="card-panel">

    <h5>Andamentos</h5>

    @if(count($sinister->progress))

        <ul class="collapsible popout">

            @foreach($sinister->progress as $index => $progress)

                <li>

                    <div class="collapsible-header">
                        <i class="material-icons">event_note</i>

                        {{ $progress['date'] }}
                        — {{ $progress['title'] }}
                    </div>

                    <div class="collapsible-body">

                        <div class="row">

                            <div class="col s12 m6">
                                <strong>Título:</strong>
                                {{ $progress['title'] }}
                            </div>

                            <div class="col s12 m6">
                                <strong>Tipo:</strong>
                                {{ $progressTypes[$progress['typeprogress']] ?? '-' }}
                            </div>

                            <div class="col s12">
                                <strong>Descrição:</strong>
                                {{ $progress['description'] ?: '-' }}
                            </div>

                        </div>

                        <div class="row">

                            <div class="col s12">
                                <h6>Anexos</h6>
                            </div>

                            @forelse($progress['annexes'] as $annex)

                                @php
                                    $extension = strtolower(
                                        ltrim((string) $annex['type'], '.')
                                    );

                                    $isImage = in_array(
                                        $extension,
                                        ['jpg', 'jpeg', 'png', 'gif']
                                    );
                                @endphp

                                <div class="col s12 m4 center">

                                    <div class="card">

                                        <div class="card-content">

                                            @if($isImage)

                                                <a
                                                    href="{{ $annex['url'] }}"
                                                    target="_blank"
                                                >
                                                    <img
                                                        src="{{ $annex['thumburl'] }}"
                                                        alt="Anexo"
                                                        style="max-width:100%; max-height:140px;"
                                                    >
                                                </a>

                                            @else

                                                <i class="material-icons large">
                                                    @if($extension === 'pdf')
                                                        picture_as_pdf
                                                    @elseif(in_array($extension, ['doc', 'docx']))
                                                        description
                                                    @elseif(in_array($extension, ['xls', 'xlsx']))
                                                        table_chart
                                                    @else
                                                        attach_file
                                                    @endif
                                                </i>

                                                <br>

                                                <a
                                                    href="{{ $annex['url'] }}"
                                                    target="_blank"
                                                >
                                                    Abrir arquivo
                                                </a>

                                            @endif

                                        </div>

                                    </div>

                                </div>

                            @empty

                                <div class="col s12">
                                    <p class="center">
                                        Nenhum anexo encontrado.
                                    </p>
                                </div>

                            @endforelse

                        </div>

                        {{-- Como no antigo: qualquer andamento pode ser excluído enquanto o sinistro estiver aberto --}}
                        @if($canChangeProgress ?? false)
                            @include('sinister.partials.progress-actions')
                        @endif

                    </div>

                </li>

            @endforeach

        </ul>

    @else

        <p class="center">
            Nenhum andamento encontrado.
        </p>

    @endif

</div>
