#include <iostream>
#include <vector>
#include <string>
#include <cstdlib>

using namespace std;

struct Product {
    string name;
    double price;
};

struct User {
    int id;
    string role;
};

// REQ-005 – Search and Filter (Exact function from Phase II report)
void SearchProducts(const vector<Product>& products, const string& keyword, double minPrice, double maxPrice)
{
    if (minPrice < 0 || minPrice > maxPrice)
    {
        cout << "Invalid price range" << endl;
        return;
    }
    bool found = false;
    for (size_t i = 0; i < products.size(); i++)
    {
        bool matchesKeyword = (products[i].name.find(keyword) != string::npos);
        bool withinPrice = (products[i].price >= minPrice && products[i].price <= maxPrice);
        if (matchesKeyword && withinPrice)
        {
            cout << products[i].name << endl;
            found = true;
        }
    }
    if (!found)
    {
        cout << "No results found" << endl;
    }
}

// REQ-010 – Manage Users and Roles (Exact function from Phase II report)
void ChangeUserRole(vector<User>& users, int adminId, int targetUserId, const string& newRole)
{
    // 1. Verify that the requester is an Admin
    bool isAdmin = false;
    for (size_t i = 0; i < users.size(); i++)
    {
        if (users[i].id == adminId && users[i].role == "Admin")
        {
            isAdmin = true;
            break;
        }
    }
    if (!isAdmin)
    {
        cout << "Access denied" << endl;
        return;
    }
    // 2. Validate the new role
    bool isValidRole = (newRole == "Customer" || newRole == "Shop Owner" || newRole == "Admin");
    if (!isValidRole)
    {
        cout << "Invalid role" << endl;
        return;
    }
    // 3. Find the target user and update their role
    for (size_t i = 0; i < users.size(); i++)
    {
        if (users[i].id == targetUserId)
        {
            if (adminId == targetUserId)
            {
                cout << "Cannot change your own role" << endl;
            }
            else
            {
                users[i].role = newRole;
                cout << "Role updated" << endl;
            }
            return;
        }
    }
    cout << "User not found" << endl;
}

int main(int argc, char* argv[])
{
    if (argc < 2)
    {
        cout << "Missing command" << endl;
        return 1;
    }

    string mode = argv[1];

    // Midnight Tulip products from products.php
    vector<Product> products = {
        {"Moonlit Petal", 250},
        {"Midnight Bloom", 150},
        {"Dreamy Tulip", 120},
        {"Velvet Tulip", 90},
        {"Soft Blossom", 105},
        {"Tulip Kiss", 110}
    };

    // Sample users matching Phase II test cases
    vector<User> users = {
        {1, "Customer"},
        {3, "Admin"},
        {4, "Shop Owner"},
        {5, "Admin"},
        {6, "Admin"},
        {9, "Admin"}
    };

    if (mode == "search" && argc >= 5)
    {
        string keyword = argv[2];
        double minPrice = atof(argv[3]);
        double maxPrice = atof(argv[4]);
        SearchProducts(products, keyword, minPrice, maxPrice);
    }
    else if (mode == "role" && argc >= 5)
    {
        int adminId = atoi(argv[2]);
        int targetUserId = atoi(argv[3]);
        string newRole = argv[4];
        ChangeUserRole(users, adminId, targetUserId, newRole);
    }
    else
    {
        cout << "Invalid arguments" << endl;
        return 1;
    }

    return 0;
}