<script>console.log(<?php echo json_encode($results); ?>);</script>
<div class="container-fluid bg-white py-5">
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar de Filtros -->
            <div class="col-lg-3">
                <div class="card shadow">
                    <div class="card-header">
                        <h5 class="mb-0">Filtros</h5>
                    </div>
                    <div class="card-body pb-1 px-3">
                        <form method="GET" action="/results" class="row">
                            <div class="mb-3">
                                <label for="search" class="form-label">Busca</label>
                                <input type="search" name="search" id="search" class="form-control" />
                            </div>

                            <?php foreach(Attribute::all() as $attribute): ?>
                                <?php if ($attribute->filtro != 1 || $attribute->name == "Preço"): continue; endif; ?>
                                <div class="mb-3">
                                    <label for="<?php echo $attribute->name; ?>" class="form-label"><?php echo $attribute->name; ?></label>
                                    <select id="<?php echo $attribute->name; ?>" name="<?php echo $attribute->name; ?>" class="form-select">
                                        <option value="">Todas</option>
                                        <?php foreach($attribute->getValuesForCBs() as $value): ?>
                                            <option value="<?php echo $value; ?>"><?php echo $value; ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            <?php endforeach; ?>

                            <div class="mb-3 col-12 col-lg-6">
                                <label for="preco_min" class="form-label">Preço mínimo</label>
                                <input type="number" id="preco_min" name="preco_min" class="form-control" placeholder="0">
                            </div>

                            <div class="mb-3 col-12 col-lg-6">
                                <label for="preco_max" class="form-label">Preço máximo</label>
                                <input type="number" id="preco_max" name="preco_max" class="form-control" placeholder="10000">
                            </div>

                            <button type="submit" class="btn btn-primary w-100">Filtrar</button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Conteúdo de Resultados -->
            <div class="col-lg-9">
                <h4 class="mb-4">Resultados encontrados</h4>
                <div class="row">
                    <?php
                    if (count($results) == 0): ?>
                        <div class="col-12">
                            <p class="text-muted">Nenhum anúncio encontrado com os critérios selecionados.</p>
                        </div>
                    <?php else: ?>
                        <?php $count = 0; ?>
                        <?php foreach ($results as $index => $result):
                            $imgs = $result->getAdMidia();
                            $thumb = isset($imgs[0]) ? $imgs[0]->file_path : 'placeholder.jpg';
                            ?>
                            <div class="col-md-6 col-lg-4 mb-4">
                                <?php
                                    $delay = 0;
                                    if ($count == 1) $delay = 100;
                                    elseif ($count == 2) $delay = 200;
                                ?>
                                <div class="card h-100 shadow-sm <?php echo $result->getAdDestaque() ? 'border border-warning' : ''; ?>" data-aos='fade-up' data-aos-delay='<?php echo $delay; ?>'>
                                    <img src="<?php echo htmlspecialchars($thumb); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($result->title); ?>">
                                    <div class="card-body d-flex flex-column">
                                        <h6 class="card-title fw-semibold text-truncate mb-2" title="<?php echo htmlspecialchars($result->title); ?>">
                                            <?php echo htmlspecialchars($result->title); ?>
                                        </h6>

                                        <?php if ($result->getAdDestaque()): ?>
                                            <span class="badge bg-warning text-dark mb-2" style="max-width: fit-content !important; font-size: .60rem">Destaque</span>
                                        <?php endif; ?>
                                        <h6 class="card-title"><?php echo htmlspecialchars($result->title); ?></h6>
                                        <p class="text-muted small mb-2"><?php echo substr(htmlspecialchars($result->description), 0, 60); ?>...</p>
                                        <a href="/ads/<?php echo $result->slug; ?>" class="mt-auto btn btn-outline-primary btn-sm">Ver mais</a>
                                    </div>
                                </div>
                            </div>
                            <?php $count = $count >= 2 ? 0 :($count + 1); ?>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
