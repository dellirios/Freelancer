# PRD - Product Requirements Document
## Sistema de Gestão de Eventos e Coquetéis

---

## 1. Visão Geral do Projeto

- **Nome do Projeto:** Sistema de Gestão de Eventos e Coquetéis
- **Versão:** v1.0.0
- **Data de Criação:** 15 de Janeiro de 2025
- **Autor:** Danilo
- **Status:** Em Desenvolvimento
- **Resumo Executivo:** Sistema completo para gestão de eventos, coquetéis, ingredientes e controle de estoque desenvolvido em Laravel 11. O projeto resolve a necessidade de organizar eventos com cálculo automático de custos, controle de estoque inteligente e gestão eficiente de receitas de coquetéis. O impacto esperado é a otimização de 70% do tempo gasto no planejamento de eventos e redução de 40% no desperdício de ingredientes.

## 2. Metas e Objetivos de Negócio

- **Objetivos SMART:**
  - Reduzir em 70% o tempo de planejamento de eventos nos próximos 6 meses
  - Diminuir o desperdício de ingredientes em 40% através do controle de estoque automatizado
  - Aumentar a precisão dos custos de eventos em 95% com cálculos automáticos
  - Implementar alertas de estoque mínimo para evitar 100% das faltas de ingredientes

- **Métricas de Sucesso:**
  - Tempo médio de criação de evento: < 5 minutos
  - Precisão de cálculo de custos: > 95%
  - Redução de desperdício: 40%
  - Uptime do sistema: > 99%
  - Tempo de resposta das páginas: < 2 segundos
  - Taxa de adoção pelos usuários: > 90%

## 3. Público-Alvo e Personas

- **Público-Alvo:** Profissionais de eventos, bartenders, gestores de estabelecimentos, organizadores de festas e empresas de catering que precisam de controle preciso de custos e estoque.

- **Personas:**
  - **Persona 1 - Maria (Organizadora de Eventos):**
    - Perfil: 32 anos, organizadora de eventos corporativos
    - Necessidades: Controle preciso de custos, planejamento eficiente, relatórios detalhados
    - Dores: Cálculos manuais demorados, falta de controle de estoque, desperdício de ingredientes
  
  - **Persona 2 - João (Bartender/Proprietário):**
    - Perfil: 28 anos, bartender e proprietário de bar
    - Necessidades: Gestão de receitas, controle de estoque, cálculo de margem de lucro
    - Dores: Perda de ingredientes por vencimento, dificuldade em precificar coquetéis

## 4. Requisitos Funcionais

- **Funcionalidade 1: Gestão de Coquetéis**
  - Descrição: Sistema completo de CRUD para receitas de coquetéis com ingredientes e instruções
  - Critérios de Aceitação:
    - Usuário deve conseguir criar, editar, visualizar e excluir coquetéis
    - Sistema deve calcular automaticamente o custo total baseado nos ingredientes
    - Deve permitir associar múltiplos ingredientes com quantidades específicas
    - Deve gerar fichas técnicas para impressão

- **Funcionalidade 2: Gestão de Eventos**
  - Descrição: Planejamento e controle completo de eventos com múltiplos coquetéis
  - Critérios de Aceitação:
    - Usuário deve conseguir criar eventos com data, local e observações
    - Sistema deve permitir associar múltiplos coquetéis ao evento
    - Deve calcular automaticamente o custo total do evento
    - Deve verificar disponibilidade de estoque antes da confirmação

- **Funcionalidade 3: Controle de Estoque**
  - Descrição: Sistema inteligente de controle de estoque com alertas e movimentações
  - Critérios de Aceitação:
    - Sistema deve registrar entradas e saídas de estoque automaticamente
    - Deve gerar alertas quando estoque atingir nível mínimo
    - Deve permitir consulta de histórico de movimentações
    - Deve baixar estoque automaticamente ao confirmar eventos

- **Funcionalidade 4: Gestão de Ingredientes**
  - Descrição: Cadastro completo de ingredientes com categorização e precificação
  - Critérios de Aceitação:
    - Usuário deve conseguir cadastrar ingredientes com categoria e unidade de medida
    - Sistema deve permitir definir custo por unidade
    - Deve organizar ingredientes por categorias
    - Deve permitir busca e filtros avançados

- **Funcionalidade 5: Relatórios e Dashboards**
  - Descrição: Painéis analíticos com métricas de eventos, custos e estoque
  - Critérios de Aceitação:
    - Sistema deve gerar relatórios de custos por evento
    - Deve exibir gráficos de consumo de ingredientes
    - Deve mostrar alertas de estoque em dashboard principal
    - Deve permitir exportação de relatórios em PDF

## 5. Requisitos Não-Funcionais

- **Performance:**
  - Tempo de carregamento das páginas não deve exceder 2 segundos
  - Sistema deve suportar até 1000 usuários simultâneos
  - Consultas ao banco de dados devem ser otimizadas com eager loading
  - Cache deve ser implementado para consultas frequentes

- **Segurança:**
  - Senhas devem ser criptografadas usando bcrypt
  - Autenticação obrigatória para todas as funcionalidades
  - Proteção contra ataques SQL Injection e XSS
  - Rate limiting em endpoints críticos
  - Logs de auditoria para todas as operações

- **Usabilidade:**
  - Interface deve ser responsiva para dispositivos móveis e desktop
  - Design deve seguir princípios de UX com Tailwind CSS
  - Navegação intuitiva com no máximo 3 cliques para qualquer funcionalidade
  - Feedback visual para todas as ações do usuário
  - Suporte a teclado para acessibilidade

- **Compatibilidade:**
  - Sistema deve ser compatível com Chrome, Firefox, Safari e Edge
  - Deve funcionar em dispositivos iOS e Android
  - Compatível com PHP 8.2+ e MySQL 8.0+
  - Deve funcionar em ambiente Windows com XAMPP

## 6. Fluxos do Usuário (User Flows)

- **Cenário 1: Criação de Evento**
  1. Usuário acessa página de eventos
  2. Clica em "Novo Evento"
  3. Preenche dados básicos (nome, data, local)
  4. Seleciona coquetéis e quantidades
  5. Sistema verifica disponibilidade de estoque
  6. Sistema calcula custo total automaticamente
  7. Usuário confirma e salva evento
  8. Sistema gera confirmação e baixa estoque se necessário

- **Cenário 2: Gestão de Estoque**
  1. Usuário acessa página de estoque
  2. Visualiza alertas de itens com estoque baixo
  3. Seleciona item para dar entrada
  4. Informa quantidade e motivo da entrada
  5. Sistema registra movimentação e atualiza estoque
  6. Sistema remove alerta se estoque normalizado

- **Cenário 3: Criação de Coquetel**
  1. Usuário acessa página de coquetéis
  2. Clica em "Nova Receita"
  3. Preenche nome, descrição e instruções
  4. Adiciona ingredientes com quantidades
  5. Sistema calcula custo total automaticamente
  6. Usuário salva receita
  7. Sistema disponibiliza coquetel para eventos

## 7. Escopo (Inclusões e Exclusões)

- **Em Escopo:**
  - CRUD completo de coquetéis, eventos, ingredientes e estoque
  - Cálculos automáticos de custos
  - Sistema de alertas de estoque
  - Relatórios básicos e dashboards
  - Interface web responsiva
  - API REST para integrações futuras
  - Sistema de autenticação e autorização
  - Controle de movimentações de estoque

- **Fora de Escopo:**
  - Aplicativo móvel nativo
  - Integração com sistemas de pagamento
  - Sistema de vendas/e-commerce
  - Gestão de funcionários e folha de pagamento
  - Integração com redes sociais
  - Sistema de reservas online
  - Módulo de CRM avançado

## 8. Cronograma e Marcos Importantes

- **Início do Projeto:** 01 de Janeiro de 2025
- **Marcos:**
  - **Sprint 1 (15/01/2025):** Configuração do ambiente e modelos básicos
  - **Sprint 2 (30/01/2025):** CRUD de ingredientes e categorias
  - **Sprint 3 (15/02/2025):** Sistema de coquetéis e receitas
  - **Sprint 4 (28/02/2025):** Gestão de eventos e associações
  - **Sprint 5 (15/03/2025):** Controle de estoque e movimentações
  - **Sprint 6 (30/03/2025):** Relatórios e dashboards
  - **Sprint 7 (15/04/2025):** Testes e otimizações
- **Previsão de Lançamento:** 30 de Abril de 2025

## 9. Anexos e Links

- **Links para Mockups:** [Em desenvolvimento - Figma]
- **Links para Documentação Técnica:**
  - Documentação Laravel: https://laravel.com/docs/11.x
  - Tailwind CSS: https://tailwindcss.com/docs
  - Alpine.js: https://alpinejs.dev/
- **Links para Repositório:**
  - Código fonte: c:\xampp\htdocs\gestao-eventos
  - Documentação do sistema: Sistema.md
- **Arquitetura do Banco:**
  - Arquivo SQL: db.sql
  - Migrações Laravel: database/migrations/
- **Stack Tecnológico:**
  - Backend: Laravel 11 + PHP 8.2+
  - Frontend: Blade + Tailwind CSS + Alpine.js
  - Banco: MySQL/MariaDB
  - Servidor: XAMPP (desenvolvimento)

---

**Documento criado em:** 15 de Janeiro de 2025  
**Última atualização:** 15 de Janeiro de 2025  
**Versão:** 1.0.0  
**Status:** Documento Ativo