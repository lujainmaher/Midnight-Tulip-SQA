/*
 * ============================================================================
 *  TASK 8: MUTATION TESTING INSTRUCTIONS (backend_mutants.cpp)
 * ============================================================================
 *  How to run each mutant (M1 - M10):
 *    1. Comment out the ORIGINAL line of code.
 *    2. Uncomment ONE mutant line (e.g., [M1]).
 *    3. Compile in Command Prompt:
 *         g++ backend_mutants.cpp -o mutant.exe
 *    4. Run the test cases against mutant.exe:
 *         - SearchProducts: mutant.exe search <keyword> <minPrice> <maxPrice>
 *         - ChangeUserRole: mutant.exe role <adminId> <targetUserId> <newRole>
 *    5. Compare the output with the original backend.exe:
 *         - Output is DIFFERENT  -> KILLED   (test caught the bug)
 *         - Output is the SAME   -> SURVIVED (need a stronger test case)
 *    6. Comment the mutant line back out, restore the ORIGINAL line, and
 *       repeat for the next mutant.
 *
 *  Mutant IDs:
 *    - SearchProducts (REQ-005): M1 - M5
 *    - ChangeUserRole (REQ-010): M6 - M10
 *
 *  Mutation Score Formula:
 *    Mutation Score = (Killed Mutants / Total Non-Equivalent Mutants) * 100%
 * ============================================================================
 */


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

// REQ-005 – Search and Filter
void SearchProducts(const vector<Product>& products, const string& keyword, double minPrice, double maxPrice)
{
    // ORIGINAL:
    if (minPrice < 0 || minPrice > maxPrice)
    // [M1] ROR (Relational Operator Replacement): < changed to <=
    //if (minPrice <= 0 || minPrice > maxPrice)
    // [M2] LCR (Logical Connector Replacement): || changed to &&
    // if (minPrice < 0 && minPrice > maxPrice)
    {
        cout << "Invalid price range" << endl;
        return;
    }

    bool found = false;
    for (size_t i = 0; i < products.size(); i++)
    {
        // ORIGINAL:
        bool matchesKeyword = (products[i].name.find(keyword) != string::npos);
        // [M3] ROR: != changed to ==
        // bool matchesKeyword = (products[i].name.find(keyword) == string::npos);

        // ORIGINAL:
        bool withinPrice = (products[i].price >= minPrice && products[i].price <= maxPrice);
        // [M4] ROR: >= changed to >
       //  bool withinPrice = (products[i].price > minPrice && products[i].price <= maxPrice);

        // ORIGINAL:
        if (matchesKeyword && withinPrice)
        // [M5] LCR: && changed to ||
        // if (matchesKeyword || withinPrice)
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

// REQ-010 – Manage Users and Roles
void ChangeUserRole(vector<User>& users, int adminId, int targetUserId, const string& newRole)
{
    // 1. Verify that the requester is an Admin
    bool isAdmin = false;
    for (size_t i = 0; i < users.size(); i++)
    {
        // ORIGINAL:
        if (users[i].id == adminId && users[i].role == "Admin")
        // [M6] LCR: && changed to ||
        // if (users[i].id == adminId || users[i].role == "Admin")
        {
            isAdmin = true;
            break;
        }
    }

    // ORIGINAL:
    if (!isAdmin)
    // [M7] Negation removal: !isAdmin changed to isAdmin
    //if (isAdmin)
    {
        cout << "Access denied" << endl;
        return;
    }

    // 2. Validate the new role
    // ORIGINAL:
    bool isValidRole = (newRole == "Customer" || newRole == "Shop Owner" || newRole == "Admin");
    // [M8] LCR: first || changed to &&
    //bool isValidRole = (newRole == "Customer" && newRole == "Shop Owner" || newRole == "Admin");
    if (!isValidRole)
    {
        cout << "Invalid role" << endl;
        return;
    }

    // 3. Find the target user and update their role
    for (size_t i = 0; i < users.size(); i++)
    {
        // ORIGINAL:
        if (users[i].id == targetUserId)
        // [M9] ROR: == changed to !=
        // if (users[i].id != targetUserId)
        {
            // ORIGINAL:
            if (adminId == targetUserId)
            // [M10] ROR: == changed to !=
            //if (adminId != targetUserId)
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

    vector<Product> products = {
        {"Moonlit Petal", 250},
        {"Midnight Bloom", 150},
        {"Dreamy Tulip", 120},
        {"Velvet Tulip", 90},
        {"Soft Blossom", 105},
        {"Tulip Kiss", 110}
    };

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