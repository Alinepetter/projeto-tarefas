PROJETO ACADÊMICO - LISTA DE TAREFAS EM PHP

Descrição
---------
Aplicação web desenvolvida em PHP para exibir uma lista de tarefas
e o status de cada uma, sem utilização de banco de dados.

Tecnologias
-----------
- PHP
- HTML5
- CSS3
- Apache
- AWS EC2

Estrutura
---------
lista-tarefas/
├── index.php
├── style.css
└── README.txt

Funcionamento
-------------
As tarefas são armazenadas diretamente no array $tarefas do arquivo
index.php. O comando foreach percorre o array e gera a lista
automaticamente. Os totais de tarefas, concluídas e pendentes também
são calculados pelo PHP.

Hospedagem
----------
Para publicação em uma EC2 Ubuntu com Apache:
1. Instalar Apache e PHP.
2. Copiar index.php e style.css para /var/www/html/.
3. Garantir que a porta 80 esteja liberada no Security Group.
4. Acessar http://IP-PUBLICO-DA-EC2

Entrega
-------
O professor deverá receber:
- Link público da aplicação;
- Arquivo lista-tarefas.zip.

Observação
----------
A aplicação não utiliza banco de dados, conforme solicitado na atividade.
