const MENU = [
  { rotulo: "Login", href: "/FrontEnd/html/index.html" },
  { rotulo: "Criar Agendamento", href: "/FrontEnd/html/agendamento.html" },
  { rotulo: "Listagem de Agendamentos", href: "/FrontEnd/html/listagem.html" },
  { rotulo: "Criar Despesa", href: "/FrontEnd/html/Despesas.html" },
  { rotulo: "Listagem de Despesas", href: "/FrontEnd/php/listagem_despesas.php" },
  { rotulo: "Criar Serviço", href: "/FrontEnd/html/criar_servico.html" },
  { rotulo: "Listagem de Serviços", href: "/FrontEnd/php/listar_servico.php" },
  { rotulo: "Dashboard", href: "/dashboard_jucelda/", atual: true },
];

export default function Layout({ children }) {
  return (
    <>
      <header className="sticky top-0 z-10 flex min-h-[72px] flex-col items-stretch bg-primaria px-3.5 py-2 text-white menu:min-h-[82px] menu:flex-row menu:items-center menu:px-6 menu:py-2.5">
        <a href="/FrontEnd/html/index.html" className="inline-flex items-center gap-3.5 text-inherit no-underline">
          <img src="/FrontEnd/Images/logo_sem_fundo.png" alt="Logo do Salão Jucelda" className="block h-12 w-12 object-contain menu:h-[58px] menu:w-[58px]"/>
          <h1 className="m-0 text-[17px] font-semibold menu:text-[21px]">Sistema de Gestão do Salão</h1></a>
</header>


      <nav
        aria-label="Menu principal"
        className="bg-menu p-2 menu:fixed menu:top-[82px] menu:bottom-0 menu:left-0 menu:w-[235px] menu:overflow-y-auto menu:px-3 menu:py-[18px]"
      >
        <ul className="m-0 flex list-none flex-wrap gap-0.5 p-0 menu:block menu:space-y-1">
          {MENU.map((item) => (
            <li key={item.rotulo}>
              <a
                href={item.href}
                aria-current={item.atual ? "page" : undefined}
                className="block rounded-controle p-2 text-sm text-primaria-escura no-underline hover:bg-menu-ativo aria-[current=page]:bg-menu-ativo menu:px-3 menu:py-2.5 menu:text-base"
              >
                {item.rotulo}
              </a>
            </li>
          ))}
        </ul>
      </nav>

      <main className="px-4 py-5 menu:ml-[235px] menu:p-8">
        <div className="mx-auto flex max-w-[1050px] flex-col gap-6">{children}</div>
      </main>
    </>
  );
}