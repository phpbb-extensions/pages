<?php
/**
*
* Pages extension for the phpBB Forum Software package.
* @Traduzido por: http://phpbbportugal.com - segundo as normas do Acordo Ortográfico, null2 and update by eunaumtenhoid (c) 2017 [ver 2.0.2] (https://github.com/phpBBTraducoes)
*
* @copyright (c) 2014 phpBB Limited <https://www.phpbb.com>
* @license GNU General Public License, version 2 (GPL-2.0)
*
*/

/**
* DO NOT CHANGE
*/
if (!defined('IN_PHPBB'))
{
	exit;
}

if (empty($lang) || !is_array($lang))
{
	$lang = array();
}

// DEVELOPERS PLEASE NOTE
//
// All language files should use UTF-8 as their encoding and the files must not contain a BOM.
//
// Placeholders can now contain order information, e.g. instead of
// 'Page %s of %s' you can (and should) write 'Page %1$s of %2$s', this allows
// translators to re-order the output of data while ensuring it remains correct
//
// You do not need this where single placeholders are used, e.g. 'Message %d' is fine
// equally where a string contains only two placeholders which are used to wrap text
// in a url you again do not need to specify an order e.g., 'Click %sHERE%s' is fine
//
// Some characters you may want to copy&paste:
// ’ » “ ” …
//

$lang = array_merge($lang, array(
	// Manage page
	'ACP_PAGES_MANAGE'					=> 'Gerenciar Páginas',
	'ACP_PAGES_MANAGE_EXPLAIN'			=> 'A partir desta página, pode adicionar, editar e excluir páginas personalizadas.',
	'ACP_PAGES_CREATE_PAGE'				=> 'Criar páginas',
	'ACP_PAGES_CREATE_PAGE_EXPLAIN'		=> 'Usando o formulário abaixo, pode criar uma nova página personalizada para o seu Fórum.',
	'ACP_PAGES_EDIT_PAGE'				=> 'Editar página',
	'ACP_PAGES_EDIT_PAGE_EXPLAIN'		=> 'Usando o formulário abaixo, pode modificar uma página personalizada existente no seu Fórum.',

	// Display pages list
	'ACP_PAGES_TITLE'					=> 'Nome',
	'ACP_PAGES_DESCRIPTION'				=> 'Descrição',
	'ACP_PAGES_ROUTE'					=> 'Route',
	'ACP_PAGES_TEMPLATE'				=> 'Template',
	'ACP_PAGES_ORDER'					=> 'Ordem',
	'ACP_PAGES_LINK'					=> 'Link',
	'ACP_PAGES_VIEW'					=> 'Ver página',
	'ACP_PAGES_VIEW_SAVED'	=> 'Ver página salva (abre em uma nova guia)',
	'ACP_PAGES_STATUS'					=> 'Estatuto',
	'ACP_PAGES_ALL_STATUSES'			=> 'Todos os status',
	'ACP_PAGES_FILTER'					=> 'Filtrar',
	'ACP_PAGES_FILTER_EMPTY'			=> 'Nenhuma página corresponde a esses filtros',
	'ACP_PAGES_SEARCH_QUERY_TOO_LONG'	=> 'O texto da pesquisa é longo demais. Encurte-o e tente novamente.',
	'ACP_PAGES_PUBLISHED'				=> 'Publicada',
	'ACP_PAGES_PUBLISHED_NO_GUEST'		=> 'Publicada (apenas membros)',
	'ACP_PAGES_PRIVATE'					=> 'Privada',
	'ACP_PAGES_EMPTY'					=> 'Não há páginas',

	// Link ordering
	'ACP_PAGES_ORDER_LINKS'	=> 'Reordenar links de páginas',
	'ACP_PAGES_ORDER_LINKS_HELP'	=> 'Escolha um local para o link e mova suas páginas na ordem desejada. As alterações se aplicam a este local quando você salva.',
	'ACP_PAGES_ORDER_EMPTY'	=> 'Atribua pelo menos duas páginas ao mesmo local do link para definir sua ordem.',
	'ACP_PAGES_ORDER_UNSAVED'	=> 'Você tem alterações não salvas.',
	'ACP_PAGES_ORDER_SAVE'	=> 'Salvar ordem dos links',
	'ACP_PAGES_ORDER_SAVED'	=> 'A ordem dos links das páginas foi salva.',
	'ACP_PAGES_ORDER_STALE'	=> 'Links de páginas ou sua ordem alterada. Revise a lista atual e tente novamente.',

	// Page link icon cache
	'ACP_PAGES_ICON_CACHE'				=> 'Cache de ícones dos links das páginas',
	'ACP_PAGES_ICON_CACHE_EXPLAIN'		=> 'Limpe o cache de ícones após adicionar, renomear, mover ou remover arquivos de imagem personalizados para os links das páginas.',
	'ACP_PAGES_ICON_CACHE_PURGE'		=> 'Limpar cache de ícones',

	// Messages shown to user
	'ACP_PAGES_DELETE_CONFIRM'			=> 'Tem certeza que deseja excluir esta página?',
	'ACP_PAGES_DELETE_SUCCESS'			=> 'Página excluída com sucesso.',
	'ACP_PAGES_DELETE_ERRORED'			=> 'A página não pode ser excluída.',
	'ACP_PAGES_ADD_SUCCESS'				=> 'Página criada com sucesso.',
	'ACP_PAGES_EDIT_SUCCESS'			=> 'Página atualizada com sucesso.',
	'ACP_PAGES_EDIT_ERRORED'			=> 'A página não pode ser editada.',
	'ACP_PAGES_VALIDATION_REQUIRED'		=> 'Campo obrigatório em falta',
	'ACP_PAGES_VALIDATION_NOT_UNIQUE'	=> 'A entrada não é única.',
	'ACP_PAGES_VALIDATION_INVALID_CHARACTERS' => 'A entrada tem caracteres inválidos.',

	// Add/edit page
	'ACP_PAGES_SETTINGS'				=> 'Configurar página',
	'ACP_PAGES_ACCESS_SETTINGS'			=> 'Acesso à página',
	'ACP_PAGES_APPEARANCE_SETTINGS'		=> 'Aparência da página',
	'ACP_PAGES_LINK_SETTINGS'			=> 'Links para a página',
	'ACP_PAGES_FORM_TITLE'				=> 'Título da página',
	'ACP_PAGES_REQUIRED_LABEL'		=> '%s (obrigatório)',
	'ACP_PAGES_FORM_DESC'				=> 'Descrição da página',
	'ACP_PAGES_FORM_DESC_EXPLAIN'		=> 'Exibida na lista de páginas do ACP.',
	'ACP_PAGES_FORM_DESC_DISPLAY'		=> 'Mostrar a descrição ao passar o cursor sobre o link',
	'ACP_PAGES_FORM_ROUTE'				=> 'Caminho da URL da página',
	'ACP_PAGES_FORM_ROUTE_EXPLAIN'		=> 'A última parte da URL da página, por exemplo, <samp>%1$s<strong>%2$s</strong></samp>. Use apenas letras, números, hífens e sublinhados.',
	'ACP_PAGES_URL_EXAMPLE_ROUTE'		=> 'sua-rota',
	'ACP_PAGES_FORM_CONTENT'			=> 'Conteúdo da página',
	'ACP_PAGES_PREVIEW_CONTENT'			=> 'Prévia do conteúdo',
	'ACP_PAGES_PREVIEW_HELP'			=> 'Esta prévia mostra como o conteúdo do seu rascunho está formatado. Por segurança, imagens e mídias externas são substituídas por marcadores de posição e os recursos interativos ficam desativados. A aparência da página publicada pode variar conforme o modelo e o estilo do visitante.',
	'ACP_PAGES_PREVIEW_MEDIA'			=> 'Mídia incorporada',
	'ACP_PAGES_PREVIEW_LOADING'			=> 'Gerando prévia…',
	'ACP_PAGES_PREVIEW_ERROR'			=> 'Não foi possível exibir a prévia.',
	'ACP_PAGES_PREVIEW_TOO_LARGE'		=> 'O rascunho é grande demais para a prévia. O limite da prévia é de %d KiB.',
	'ACP_PAGES_PREVIEW_RETRY'			=> 'Tentar exibir a prévia novamente',
	'ACP_PAGES_FORM_CONTENT_EXPLAIN'	=> 'Na criação do conteúdo pode usar Markdown, BBCodes phpBB, smilies e URLs mágicos ou pode ativar o modo HTML. No modo HTML, Markdown, BBCodes, smilies e URLs mágicos não funcionam, mas pode usar qualquer sintaxe HTML válida. Atente que este conteúdo será mostrado no Template HTML existente, pelo que não deve incluir DOCTYPE, HTML, BODY ou tags HEAD. No entanto podem ser usadas todas as outras tags de formatação HTML, incluindo IFRAME, SCRIPT, STYLE, EMBED, VIDEO, etc.',
	'ACP_PAGES_PARSE_MARKDOWN'			=> 'Processar Markdown',
	'ACP_PAGES_STATUS_BBCODE'	=> 'BBCode',
	'ACP_PAGES_STATUS_SMILIES'	=> 'Smileys',
	'ACP_PAGES_STATUS_LINKS'	=> 'Links automáticos',
	'ACP_PAGES_STATUS_MARKDOWN'	=> 'Markdown',
	'ACP_PAGES_STATUS_HTML'	=> 'HTML',
	'ACP_PAGES_FORM_TEMPLATE'			=> 'Modelos de página',
	'ACP_PAGES_CUSTOM_TEMPLATE'			=> 'Usar um modelo de página personalizado',
	'ACP_PAGES_FORM_TEMPLATE_EXPLAIN'	=> 'Modelos de páginas personalizadas com nomes <samp>pages_*.html</samp> podem ser adicionadas à pasta phpBB’s <samp>styles/*/template</samp>.',
	'ACP_PAGES_TEMPLATE_STYLES_HELP'	=> 'Os estilos instalados compatíveis com o modelo selecionado são exibidos acima. Os visitantes cujo estilo não consegue carregá-lo verão o modelo padrão se seu estilo for compatível.',
	'ACP_PAGES_TEMPLATE_MISSING'	=> 'Arquivo ausente',
	'ACP_PAGES_TEMPLATE_ALL_STYLES'		=> 'Todos os estilos instalados',
	'ACP_PAGES_TEMPLATE_NO_STYLES'	=> 'Indisponível em todos os estilos instalados',
	'ACP_PAGES_TEMPLATE_SAVED_UNAVAILABLE'	=> 'Nenhum estilo instalado é compatível com o modelo salvo. Os visitantes verão o modelo padrão se o estilo for compatível. A seleção será mantida até você escolher outro modelo.',
	'ACP_PAGES_TEMPLATE_UNAVAILABLE'	=> 'Escolha um modelo de página compatível com um estilo instalado.',
	'ACP_PAGES_FORM_LINKS'				=> 'Localizações do link da página',
	'ACP_PAGES_FORM_LINK_LOCATIONS_HELP'=> 'Escolha onde os links para esta página aparecem. Desmarque todas as caixas de seleção para remover todos os links para esta página.',
	'ACP_PAGES_FORM_ICON_FONT'			=> 'Ícone do link da página',
	'ACP_PAGES_FORM_LINK_ICON_EXPLAIN'	=> 'Digite o nome de um ícone do <a href="%s" target="_blank">Font Awesome</a>. Deixe o campo em branco para usar uma imagem personalizada correspondente ou o ícone padrão de Páginas.',
	'ACP_PAGES_ICON_PREVIEW_UNKNOWN'	=> 'Nenhum ícone correspondente na folha de estilo Font Awesome carregada.',
	'ACP_PAGES_CUSTOM_ICON'				=> 'Usar uma imagem personalizada',
	'ACP_PAGES_CUSTOM_ICON_FILENAME'	=> 'Comece o nome do arquivo de imagem com <samp>pages_</samp> e acrescente o valor do campo <strong>Caminho da URL da página</strong>. Use a extensão <samp>.svg</samp>, <samp>.png</samp> ou <samp>.gif</samp>. Por exemplo, se o caminho for <samp>%1$s</samp>, dê ao arquivo SVG o nome <samp>pages_%1$s.svg</samp>.',
	'ACP_PAGES_ICON_EXAMPLE_ROUTE'		=> 'demo',
	'ACP_PAGES_CUSTOM_ICON_LOCATION'	=> 'Envie a imagem para <samp>images/pages/all/</samp> na sua instalação do phpBB para usá-la em todos os estilos. Para usar outra imagem em um estilo específico, envie-a para <samp>images/pages/&lt;style&gt;/</samp> e substitua <samp>&lt;style&gt;</samp> pelo nome da pasta desse estilo.',
	'ACP_PAGES_CUSTOM_ICON_REFRESH'		=> 'Depois de adicionar, renomear, mover ou remover um arquivo de imagem, vá até <strong>%2$s</strong> e selecione <strong>%1$s</strong> para ver as alterações.',
	'ACP_PAGES_VISIBILITY'	=> 'Visibilidade da página',
	'ACP_PAGES_VISIBILITY_HELP'	=> 'As páginas publicadas ficam disponíveis para o público selecionado. Somente administradores podem visualizar páginas privadas.',
	'ACP_PAGES_AUDIENCE'	=> 'Acesso à página',
	'ACP_PAGES_AUDIENCE_HELP'	=> 'Escolha quem pode acessar a página quando ela for publicada.',
	'ACP_PAGES_AUDIENCE_EVERYONE'	=> 'Todos',
	'ACP_PAGES_AUDIENCE_MEMBERS'	=> 'Somente usuários registrados',
	'ACP_PAGES_BROWSER_TITLE'	=> 'Título do navegador',
	'ACP_PAGES_TITLE_ORDER_HELP'	=> 'Escolha o formato do título mostrado nas guias do navegador.',
	'ACP_PAGES_TITLE_ORDER_PAGE_FIRST'	=> 'Título da página - Nome do site',
	'ACP_PAGES_TITLE_ORDER_SITE_FIRST'	=> 'Nome do site - Título da página',
	'PARSE_HTML'						=> 'Modo HTML',

	// Page link location names
	'NAV_BAR_LINKS_BEFORE'				=> 'Barra de navegação – antes do FAQ',
	'NAV_BAR_LINKS_AFTER'				=> 'Barra de navegação – depois do FAQ',
	'NAV_BAR_CRUMBS_BEFORE'				=> 'Barra de navegação – antes da trilha de navegação',
	'NAV_BAR_CRUMBS_AFTER'				=> 'Barra de navegação – depois da trilha de navegação',
	'FOOTER_TIMEZONE_BEFORE'			=> 'Rodapé – antes do fuso horário',
	'FOOTER_TIMEZONE_AFTER'				=> 'Rodapé – depois do fuso horário',
	'FOOTER_TEAMS_BEFORE'				=> 'Rodapé – antes do link para a equipe',
	'FOOTER_TEAMS_AFTER'				=> 'Rodapé – depois do link para a equipe',
	'QUICK_LINK_MENU_BEFORE'			=> 'Links rápidos – no topo do menu',
	'QUICK_LINK_MENU_AFTER'				=> 'Links rápidos – no final do menu',

	// Grouped link locations in the page editor
	'ACP_PAGES_LINK_GROUP_NAVIGATION'					=> 'Barra de navegação',
	'ACP_PAGES_LINK_GROUP_FOOTER'						=> 'Rodapé',
	'ACP_PAGES_LINK_GROUP_QUICK_LINKS'					=> 'Links rápidos',
	'ACP_PAGES_LINK_GROUP_OTHER'						=> 'Outros locais',
	'ACP_PAGES_LINK_OPTION_NAV_BAR_LINKS_BEFORE'		=> 'Antes do FAQ',
	'ACP_PAGES_LINK_OPTION_NAV_BAR_LINKS_AFTER'			=> 'Depois do FAQ',
	'ACP_PAGES_LINK_OPTION_NAV_BAR_CRUMBS_BEFORE'		=> 'Antes da trilha de navegação',
	'ACP_PAGES_LINK_OPTION_NAV_BAR_CRUMBS_AFTER'		=> 'Depois da trilha de navegação',
	'ACP_PAGES_LINK_OPTION_FOOTER_TIMEZONE_BEFORE'		=> 'Antes do fuso horário',
	'ACP_PAGES_LINK_OPTION_FOOTER_TIMEZONE_AFTER'		=> 'Depois do fuso horário',
	'ACP_PAGES_LINK_OPTION_FOOTER_TEAMS_BEFORE'			=> 'Antes do link para a equipe',
	'ACP_PAGES_LINK_OPTION_FOOTER_TEAMS_AFTER'			=> 'Depois do link para a equipe',
	'ACP_PAGES_LINK_OPTION_QUICK_LINK_MENU_BEFORE'		=> 'No topo do menu',
	'ACP_PAGES_LINK_OPTION_QUICK_LINK_MENU_AFTER'		=> 'No final do menu',
	'ACP_PAGES_LINK_OPTION_FOOTER_COPYRIGHT_BEFORE'		=> 'Antes do aviso de direitos autorais',
	'ACP_PAGES_LINK_OPTION_FOOTER_COPYRIGHT_AFTER'		=> 'Depois do aviso de direitos autorais',
));
