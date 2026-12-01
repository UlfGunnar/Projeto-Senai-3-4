// Cartão padrão: borda #d8e0d9, raio 5px, fundo branco, título verde 24px.
export default function Card({ titulo, className = "", children }) {
  return (
    <section className={`rounded-card border border-borda bg-white p-4 menu:p-6 ${className}`}>
      {titulo && (
        <h2 className="mb-2 text-xl font-bold text-primaria menu:text-2xl">{titulo}</h2>
      )}
      {children}
    </section>
  );
}
