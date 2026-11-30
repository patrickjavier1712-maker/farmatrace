describe('CP-F1 (FARMATRACE-8): Flujo E2E de login y carga operativa del POS', () => {
  beforeEach(() => {
    cy.on('uncaught:exception', (err) => {
      if (err.message.includes('Script error')) {
        return false;
      }
    });
  });

  it('permite autenticar al cajero y cargar el modulo POS', () => {
    cy.visit('/login');
    cy.get('input[name="email"]').type('cajero@mibotica.test');
    cy.get('input[name="password"]').type('password');
    cy.get('button[type="submit"]').click();

    cy.url().should('not.include', '/login');
    cy.visit('/pos');
    cy.url().should('include', '/pos');
    cy.get('body').should('not.contain', 'Error interno del servidor');
    cy.get('form').should('exist');
  });
});