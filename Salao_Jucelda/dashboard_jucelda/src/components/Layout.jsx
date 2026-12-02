// Cabeçalho + menu lateral no mesmo padrão do Sistema de Gestão do Salão.
// ATENÇÃO: ajuste os href abaixo para os caminhos reais das suas páginas PHP.
const MENU = [
  { rotulo: "Dashboard", href: "/dashboard_jucelda/", atual: true },
  { rotulo: "Cadastro", href: "/FrontEnd/html/cadastro.html" },
  { rotulo: "Agendamento", href: "/FrontEnd/html/agendamento.html" },
  { rotulo: "Listagem de agendamentos", href: "/FrontEnd/html/listagem_agendamentos.html" },
  { rotulo: "Criar despesa", href: "/FrontEnd/html/criar_despesa.html" },
  { rotulo: "Listagem de despesas", href: "/FrontEnd/html/listagem_despesas.html" },
];

export default function Layout({ children }) {
  return (
    <>
      <header className="sticky top-0 z-10 flex min-h-[72px] flex-col items-stretch bg-primaria px-3.5 py-2 text-white menu:min-h-[82px] menu:flex-row menu:items-center menu:px-6 menu:py-2.5">
        <a href="/" className="inline-flex items-center gap-3.5 text-inherit no-underline">
          <h1 className="m-0 text-[17px] font-semibold menu:text-[21px]">
            Sistema de Gestão do Salão
          </h1>
        </a>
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
