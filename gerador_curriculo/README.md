# Projeto: Gerador de Currículos em PHP

## Descrição
Este projeto é um gerador de currículos web interativo desenvolvido como parte da Atividade Prática Orientada (APO) da disciplina de Fundamentos de Programação para Internet da UNIPAR EAD. 

O sistema permite que um usuário preencha seus dados pessoais (com cálculo automático da idade) e adicione dinamicamente suas experiências profissionais. Por fim, o backend processa as informações para gerar um currículo formatado que pode ser impresso ou salvo em PDF.

## Tecnologias Utilizadas
* *Backend:* PHP
* *Frontend:* HTML5, CSS3 (Tailwind CSS via CDN), JavaScript (Vanilla)
* *Versionamento:* Git e GitHub
* *Ambiente Local:* Xampp

## Funcionalidades
1. Formulário de coleta de dados pessoais.
2. Cálculo automático da idade do usuário via JavaScript baseado na data de nascimento.
3. Inclusão dinâmica de novos campos de experiências profissionais (botão +).
4. Formatação visual do currículo gerado utilizando PHP para processamento do array de dados.
5. Integração com a função window.print() do navegador para salvar o currículo.

## Como rodar o projeto localmente
1. Instale o [Xampp](https://www.apachefriends.org/pt_br/index.html).
2. Abra o Painel de Controle do Xampp e inicie o serviço *Apache*.
3. Navegue até o diretório de instalação do Xampp (geralmente C:\xampp\htdocs).
4. Crie uma pasta chamada gerador_curriculo.
5. Clone ou extraia os arquivos deste repositório dentro da pasta criada.
6. Abra seu navegador e acesse: http://localhost/gerador_curriculo/index.php.