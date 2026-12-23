# Classic Comfort E-Commerce Scrum Artifacts

## 1. Product Vision

To create a convenient, secure, and user-friendly e-commerce platform that enables customers to easily discover, purchase, and track furniture products online while providing administrators with efficient tools for managing products, inventory, customers, and orders.

## 2. Product Goal

Develop a functional e-commerce platform that allows customers to register accounts, browse and search for furniture, add products to a shopping cart, complete purchases, and view their orders, while enabling administrators to manage products, inventory, and customer orders.

## 3. Product Backlog

| Priority | Product backlog item | Points |
| ---: | --- | ---: |
| 1 | Product catalogue | 3 |
| 2 | Search products | 3 |
| 3 | Filter products by category | 2 |
| 4 | Customer registration | 5 |
| 5 | Customer login and logout | 5 |
| 6 | Add product to cart | 3 |
| 7 | Update cart quantity | 2 |
| 8 | Remove cart item | 1 |
| 9 | Validate stock | 3 |
| 10 | Calculate cart total | 2 |
| 11 | Calculate VAT | 2 |
| 12 | Checkout and create order | 5 |
| 13 | View order history | 3 |
| 14 | Admin product management | 8 |
| 15 | Admin order management | 5 |
| 16 | Customer confirmation email | 3 |

## 4. User Stories

1. As a customer, I want to browse furniture by category so that I can find suitable products quickly.
2. As a customer, I want to search by product name so that I can locate a specific item.
3. As a customer, I want to view product price and stock so that I can make an informed purchase.
4. As a customer, I want to register an account so that my orders can be associated with me.
5. As a customer, I want to log in securely so that I can view my personal information and orders.
6. As a customer, I want to add a product to my cart so that I can buy it later.
7. As a customer, I want to change item quantities so that my order is accurate.
8. As a customer, I want to remove an item so that I can correct my cart before checkout.
9. As a customer, I want stock to be checked before checkout so that I cannot buy unavailable goods.
10. As a customer, I want to see my subtotal, VAT, and total so that I understand the final cost.
11. As a customer, I want to submit delivery and payment details so that I can complete an order.
12. As a customer, I want an order confirmation so that I know my purchase was recorded.
13. As a customer, I want to view order history so that I can track previous purchases.
14. As an administrator, I want to add and update products so that the catalogue stays current.
15. As an administrator, I want to update stock so that product availability is accurate.
16. As an administrator, I want to view and update order status so that orders can be fulfilled.

## 5. Backlog Prioritization

The highest priority is the smallest usable purchase flow: catalogue, discovery, cart, stock validation, totals, and checkout. Authentication and administration follow because they support repeat customers and operational management. Notifications and advanced reporting are lower priority because they are not required to demonstrate the first usable increment.

## 6. Story Point Estimates

The team uses relative Fibonacci estimates: 1, 2, 3, 5, and 8. One point is a very small isolated change; 8 points indicates work that should be split before a sprint commitment. The estimates in the Product Backlog are the initial team estimates and must be reviewed during refinement.

## 7. Sprint Goal

Deliver a demonstrable PHP purchase-flow foundation in which a customer can browse the Classic Comfort catalogue, add furniture to a session cart, update quantities, receive stock validation, and see a correct cart total.

## 8. Sprint Backlog

- Product catalogue - 3 points - Done
- Search products - 3 points - Done
- Filter products by category - 2 points - Done
- Add product to cart - 3 points - Done
- Update cart quantity - 2 points - Done
- Calculate cart total - 2 points - Done
- Validate stock - 3 points - In progress
- Remove cart item - 1 point - To do
- Checkout and create order - 5 points - In progress

## 9. Definition of Done

- Acceptance criteria are agreed by the Product Owner.
- PHP code is committed on a feature branch and reviewed through a pull request.
- The feature works through the PHP server with no unhandled errors.
- Input is validated on the server and output is safely escaped.
- Cart totals and stock rules are covered by tests or documented checks.
- The relevant Scrum artifact is updated.
- The Product Owner accepts the completed story during review.

## 10. Team Contributions

See [Team-Contributions.md](Team-Contributions.md) for ownership, evidence, and remaining work.
