<?php
require_once __DIR__ . "/config/auth.php";
$empresa_id = exigir_login_pagina();
$empresa_nome = $_SESSION["empresa_nome"] ?? "Minha Empresa";
$pagina_atual = "fluxo-caixa";
$titulo = "Fluxo de Caixa";
include __DIR__ . "/partials/topo.php";
?>

        <section class="resumo-grid">
            <div class="resumo-card entradas">
                <h3>Entradas</h3>
                <strong id="totalEntradas">R$ 0,00</strong>
                <span>Receitas recebidas e entradas manuais</span>
            </div>
            <div class="resumo-card saidas">
                <h3>Saídas</h3>
                <strong id="totalSaidas">R$ 0,00</strong>
                <span>Despesas pagas e saídas manuais</span>
            </div>
            <div class="resumo-card saldo" id="cardSaldo">
                <h3>Saldo</h3>
                <strong id="totalSaldo">R$ 0,00</strong>
                <span>Entradas menos saídas</span>
            </div>
        </section>

        <section class="card">
            <div class="section-title">
                <h2>Registrar Movimentação</h2>
                <p>Receitas recebidas e despesas pagas entram sozinhas aqui. Use este formulário para lançamentos avulsos.</p>
            </div>

            <form id="formMov">
                <div class="form-grid">
                    <div class="campo campo-full">
                        <label for="descricao">Descrição</label>
                        <input type="text" id="descricao" name="descricao" maxlength="255" placeholder="Ex: Aporte do sócio" required>
                    </div>
                    <div class="campo">
                        <label for="tipo">Tipo</label>
                        <select id="tipo" name="tipo" required>
                            <option value="">Selecione o tipo</option>
                            <option value="ENTRADA">Entrada</option>
                            <option value="SAIDA">Saída</option>
                        </select>
                    </div>
                    <div class="campo">
                        <label for="valor">Valor</label>
                        <input type="number" id="valor" name="valor" placeholder="0,00" min="0" step="0.01" required>
                    </div>
                    <div class="campo">
                        <label for="data">Data</label>
                        <input type="date" id="data" name="data" required>
                    </div>
                </div>

                <div class="form-acoes">
                    <button type="reset" class="btn btn-cancelar">Limpar</button>
                    <button type="submit" class="btn btn-primary">Registrar Movimentação</button>
                </div>
            </form>
        </section>

        <section class="card">
            <div class="lista-header">
                <div>
                    <h2>Movimentações</h2>
                    <p>Todas as entradas e saídas do caixa.</p>
                </div>
                <button type="button" class="btn btn-outline" id="btnAtualizar">Atualizar</button>
            </div>

            <div class="filtros">
                <div class="filtro">
                    <label for="buscar">Buscar</label>
                    <input type="text" id="buscar" placeholder="Descrição...">
                </div>
                <div class="filtro">
                    <label for="filtroTipo">Tipo</label>
                    <select id="filtroTipo">
                        <option value="">Todos</option>
                        <option value="ENTRADA">Entrada</option>
                        <option value="SAIDA">Saída</option>
                    </select>
                </div>
                <div class="filtro">
                    <label for="filtroOrigem">Origem</label>
                    <select id="filtroOrigem">
                        <option value="">Todas</option>
                        <option value="RECEITA">Receita</option>
                        <option value="DESPESA">Despesa</option>
                        <option value="MANUAL">Manual</option>
                    </select>
                </div>
                <div class="filtro">
                    <label for="filtroData">Data</label>
                    <input type="date" id="filtroData">
                </div>
            </div>

            <div class="tabela-container">
                <table class="tabela">
                    <thead>
                        <tr>
                            <th>Data</th>
                            <th>Descrição</th>
                            <th>Origem</th>
                            <th>Tipo</th>
                            <th>Valor</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody id="listaMov"></tbody>
                </table>

                <div id="listaVazia" class="lista-vazia" style="display: none;">
                    <div class="icone">+</div>
                    <h3>Nenhuma movimentação encontrada</h3>
                    <p>Registre uma movimentação ou altere os filtros.</p>
                </div>
            </div>

            <div id="paginacao" class="paginacao"></div>
        </section>
    </main>

    <script src="js/finza.js"></script>
    <script src="js/fluxo-caixa.js"></script>
</body>
</html>
