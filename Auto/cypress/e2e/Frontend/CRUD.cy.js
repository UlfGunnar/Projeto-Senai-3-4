/// <reference types="cypress" />

describe ('CRUD Serviço', () => {
    const servico = 'teste' + Date.now()

    it('Create', () => {


        cy.visit('https://pedrolucasrodrigues.com.br/FrontEnd/html/criar_servico.html')
        cy.get('[name="nome_servico"]').type(servico)
        cy.get('[name="tempo_estimado"]').type('12:00')
        cy.get('[name="valor"]').type('67')
        cy.get('[type="submit"]').click()
        cy.get('p').should('have.text', 'Serviço cadastrado com sucesso!')
        cy.get('.popup-despesa-acoes > button').should('be.visible')
    });
});