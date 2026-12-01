import { PieChart, Pie, Cell, Tooltip, Legend, ResponsiveContainer } from "recharts";
import { useApi } from "../useAPI";
import Card from "./Card";

// Verde do sistema primeiro; depois cores de apoio para manter as fatias distinguíveis
const Cores = [
  "#2f7047", "#3498DB", "#F1C40F", "#9B59B6", "#E67E22",
  "#1ABC9C", "#E84393", "#34495E", "#E74C3C", "#95A5A6",
];

export default function Pizza_Servico() {
  const { dados, erro, carregando } = useApi("servicos.php");

  if (carregando) return <p className="text-suave">Carregando...</p>;
  if (erro) return <p className="text-suave">Erro: {erro}</p>;
  if (!dados || dados.length === 0) return <p className="text-suave">Sem dados para exibir.</p>;

  return (
    <Card titulo="Pedidos por serviço" className="flex h-[27rem] w-full flex-col">
      <div className="min-h-0 flex-1">
        <ResponsiveContainer width="100%" height="100%">
          <PieChart>
            <Pie
              data={dados}
              dataKey="quantidade_servico"
              nameKey="nome_servico"
              cx="50%"
              cy="50%"
              outerRadius="80%"
              label={({ percent }) => `${(percent * 100).toFixed(0)}%`}
            >
              {dados.map((item, i) => (
                <Cell key={item.pk_servico} fill={Cores[i % Cores.length]} />
              ))}
            </Pie>
            <Tooltip formatter={(valor, nome) => [`${valor} pedidos`, nome]} />
            <Legend />
          </PieChart>
        </ResponsiveContainer>
      </div>
    </Card>
  );
}
