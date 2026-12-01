<?php
require_once __DIR__ . "/config/auth.php";
$empresa_id = exigir_login_pagina();
$empresa_nome = $_SESSION["empresa_nome"] ?? "Minha Empresa";
$pagina_atual = "despesa";
$titulo = "Despesas";
include __DIR__ . "/partials/topo.php";
?>

        <section class="resumo-grid">
            <div class="resumo-card recebidas">
                <h3>Total Pago</h3>
                <strong id="totalPago">R$ 0,00</strong>
                <span>Despesas já pagas</span>
            </div>
            <div class="resumo-card pendentes">
                <h3>Pendente</h3>
                <strong id="totalPendente">R$ 0,00</strong>
                <span>Aguardando pagamento</span>
            </div>
            <div class="resumo-card atrasadas">
                <h3>Atrasado</h3>
                <strong id="totalAtrasado">R$ 0,00</strong>
                <span>Despesas em atraso</span>
            </div>
            <div class="resumo-card canceladas">
                <h3>Cancelado</h3>
                <strong id="totalCancelado">R$ 0,00</strong>
                <span>Despesas canceladas</span>
            </div>
        </section>

        <section class="card">
            <div class="section-title">
                <h2>Cadastrar Despesa</h2>
                <p>Informe os dados da nova despesa.</p>
            </div>

            <form id="formDespesa">
                <div class="form-grid">
                    <div class="campo campo-full">
                        <label for="descricao">Descrição</label>
                        <input type="text" id="descricao" name="descricao" maxlength="255" placeholder="Ex: Aluguel do escritório" required>
                    </div>
                    <div class="campo">
                        <label for="categoria">Categoria</label>
                        <select id="categoria" name="categoria_id" required>
                            <option value="">Selecione a categoria</option>
                        </select>
                    </div>
                    <div class="campo">
                        <label for="fornecedor">Fornecedor</label>
                        <select id="fornecedor" name="fornecedor_id">
                            <option value="">Sem fornecedor</option>
                        </select>
                    </div>
                    <div class="campo">
                        <label for="valor">Valor</label>
                        <input type="number" id="valor" name="valor" placeholder="0,00" min="0" step="0.01" required>
                    </div>
                    <div class="campo">
                        <label for="data_vencimento">Data de vencimento</label>
                        <input type="date" id="data_vencimento" name="data_vencimento" required>
                    </div>
                    <div class="campo">
                        <label for="tipo">Tipo de despesa</label>
                        <select id="tipo" name="tipo" required>
                            <option value="">Selecione o tipo</option>
                            <option value="FIXA">Fixa</option>
                            <option value="VARIAVEL">Variável</option>
                        </select>
                    </div>
                    <div class="campo">
                        <label for="status">Status</label>
                        <select id="status" name="status" required>
                            <option value="PENDENTE">Pendente</option>
                            <option value="PAGO">Paga</option>
                            <option value="CANCELADO">Cancelada</option>
                        </select>
                    </div>
                </div>

                <div class="form-acoes">
                    <button type="reset" class="btn btn-cancelar">Limpar</button>
                    <button type="submit" class="btn btn-primary">Cadastrar Despesa</button>
                </div>
            </form>
        </section>

        <section class="card">
            <div class="lista-header">
                <div>
                    <h2>Despesas Cadastradas</h2>
                    <p>Consulte, edite e acompanhe suas despesas.</p>
                </div>
                <button type="button" class="btn btn-outline" id="btnAtualizar">Atualizar</button>
            </div>

            <div class="filtros">
                <div class="filtro">
                    <label for="buscar">Buscar</label>
                    <input type="text" id="buscar" placeholder="Descrição ou fornecedor...">
                </div>
                <div class="filtro">
                    <label for="filtroTipo">Tipo</label>
                    <select id="filtroTipo">
                        <option value="">Todos</option>
                        <option value="FIXA">Fixa</option>
                        <option value="VARIAVEL">Variável</option>
                    </select>
                </div>
                <div class="filtro">
                    <label for="filtroStatus">Status</label>
                    <select id="filtroStatus">
                        <option value="">Todos</option>
                        <option value="PENDENTE">Pendente</option>
                        <option value="PAGO">Paga</option>
                        <option value="ATRASADA">Atrasada</option>
                        <option value="CANCELADO">Cancelada</option>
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
                            <th>Descrição</th>
                            <th>Categoria</th>
                            <th>Fornecedor</th>
                            <th>Valor</th>
                            <th>Vencimento</th>
                            <th>Pagamento</th>
                            <th>Tipo</th>
                            <th>Status</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody id="listaDespesas"></tbody>
                </table>

                <div id="listaVazia" class="lista-vazia" style="display: none;">
                    <div class="icone">+</div>
                    <h3>Nenhuma despesa encontrada</h3>
                    <p>Cadastre uma despesa ou altere os filtros.</p>
                </div>
            </div>

            <div id="paginacao" class="paginacao"></div>
        </section>
    </main>

    <div id="modalEditar" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Editar Despesa</h2>
                <button type="button" class="btn-fechar" id="btnFecharModal">×</button>
            </div>

            <form id="formEditar">
                <input type="hidden" id="editarId" name="id">
                <div class="form-grid">
                    <div class="campo campo-full">
                        <label for="editarDescricao">Descrição</label>
                        <input type="text" id="editarDescricao" name="descricao" maxlength="255" required>
                    </div>
                    <div class="campo">
                        <label for="editarCategoria">Categoria</label>
                        <select id="editarCategoria" name="categoria_id" required></select>
                    </div>
                    <div class="campo">
                        <label for="editarFornecedor">Fornecedor</label>
                        <select id="editarFornecedor" name="fornecedor_id"></select>
                    </div>
                    <div class="campo">
                        <label for="editarValor">Valor</label>
                        <input type="number" id="editarValor" name="valor" min="0" step="0.01" required>
                    </div>
                    <div class="campo">
                        <label for="editarVencimento">Data de vencimento</label>
                        <input type="date" id="editarVencimento" name="data_vencimento" required>
                    </div>
                    <div class="campo">
                        <label for="editarPagamento">Data de pagamento</label>
                        <input type="date" id="editarPagamento" name="pago_em">
                    </div>
                    <div class="campo">
                        <label for="editarTipo">Tipo</label>
                        <select id="editarTipo" name="tipo" required>
                            <option value="FIXA">Fixa</option>
                            <option value="VARIAVEL">Variável</option>
                        </select>
                    </div>
                    <div class="campo">
                        <label for="editarStatus">Status</label>
                        <select id="editarStatus" name="status" required>
                            <option value="PENDENTE">Pendente</option>
                            <option value="PAGO">Paga</option>
                            <option value="CANCELADO">Cancelada</option>
                        </select>
                    </div>
                </div>

                <div class="form-acoes">
                    <button type="button" class="btn btn-cancelar" id="btnCancelarEdicao">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Salvar Alterações</button>
                </div>
            </form>
        </div>
    </div>

    <script src="js/finza.js"></script>
    <script src="js/despesas.js"></script>
</body>
</html>
