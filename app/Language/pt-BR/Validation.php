<?php

/**
 * Mensagens de validação em português (sobrescreve as do CodeIgniter).
 * {field} = nome do campo, {param} = parâmetro da regra.
 */
return [
    // Gerais
    'noRuleSets'      => 'Nenhum conjunto de regras foi definido.',
    'ruleNotFound'    => '{0} não é uma regra válida.',
    'groupNotFound'   => '{0} não é um grupo de regras.',
    'groupNotArray'   => 'O grupo de regras {0} deve ser um array.',
    'invalidTemplate' => '{0} não é um template de validação válido.',

    // Regras
    'alpha'                 => 'O campo {field} deve conter apenas letras.',
    'alpha_dash'            => 'O campo {field} deve conter apenas letras, números, traços e sublinhados.',
    'alpha_numeric'         => 'O campo {field} deve conter apenas letras e números.',
    'alpha_numeric_punct'   => 'O campo {field} contém caracteres não permitidos.',
    'alpha_numeric_space'   => 'O campo {field} deve conter apenas letras, números e espaços.',
    'alpha_space'           => 'O campo {field} deve conter apenas letras e espaços.',
    'decimal'               => 'O campo {field} deve ser um número decimal.',
    'differs'               => 'O campo {field} deve ser diferente de {param}.',
    'equals'                => 'O campo {field} deve ser exatamente: {param}.',
    'exact_length'          => 'O campo {field} deve ter exatamente {param} caracteres.',
    'greater_than'          => 'O campo {field} deve ser maior que {param}.',
    'greater_than_equal_to' => 'O campo {field} deve ser maior ou igual a {param}.',
    'hex'                   => 'O campo {field} deve conter apenas caracteres hexadecimais.',
    'in_list'               => 'O campo {field} deve ser um destes: {param}.',
    'integer'               => 'O campo {field} deve ser um número inteiro.',
    'is_natural'            => 'O campo {field} deve conter apenas dígitos.',
    'is_natural_no_zero'    => 'O campo {field} deve conter apenas dígitos e ser maior que zero.',
    'is_not_unique'         => 'O campo {field} deve conter um valor já existente.',
    'is_unique'             => 'Este {field} já está em uso.',
    'less_than'             => 'O campo {field} deve ser menor que {param}.',
    'less_than_equal_to'    => 'O campo {field} deve ser menor ou igual a {param}.',
    'matches'               => 'O campo {field} não confere com o campo {param}.',
    'max_length'            => 'O campo {field} pode ter no máximo {param} caracteres.',
    'min_length'            => 'O campo {field} deve ter pelo menos {param} caracteres.',
    'not_equals'            => 'O campo {field} não pode ser: {param}.',
    'not_in_list'           => 'O campo {field} não pode ser um destes: {param}.',
    'numeric'               => 'O campo {field} deve conter apenas números.',
    'regex_match'           => 'O campo {field} não está no formato correto.',
    'required'              => 'O campo {field} é obrigatório.',
    'required_with'         => 'O campo {field} é obrigatório quando {param} está preenchido.',
    'required_without'      => 'O campo {field} é obrigatório quando {param} não está preenchido.',
    'string'                => 'O campo {field} deve ser um texto.',
    'timezone'              => 'O campo {field} deve ser um fuso horário válido.',
    'valid_email'           => 'O campo {field} deve conter um e-mail válido.',
    'valid_emails'          => 'O campo {field} deve conter apenas e-mails válidos.',
    'valid_ip'              => 'O campo {field} deve conter um IP válido.',
    'valid_url'             => 'O campo {field} deve conter uma URL válida.',
    'valid_url_strict'      => 'O campo {field} deve conter uma URL válida.',
    'valid_date'            => 'O campo {field} deve conter uma data válida.',
    'valid_json'            => 'O campo {field} deve conter um JSON válido.',

    // Cartão de crédito
    'valid_cc_num' => 'O campo {field} não parece ser um número de cartão válido.',

    // Arquivos
    'uploaded' => 'O campo {field} não recebeu um arquivo válido.',
    'max_size' => 'O arquivo do campo {field} é grande demais.',
    'is_image' => 'O arquivo do campo {field} não é uma imagem válida.',
    'mime_in'  => 'O arquivo do campo {field} não tem um tipo permitido.',
    'ext_in'   => 'O arquivo do campo {field} não tem uma extensão permitida.',
    'max_dims' => 'A imagem do campo {field} é muito grande (dimensões).',
];
